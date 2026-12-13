<?php

declare(strict_types=1);

const PROMO_CODES = ['HVOSTYK10' => 10, 'PERSHYI15' => 15];
const PET_TYPES = ['dog', 'cat'];
const PET_SIZES = ['mini', 'small', 'medium', 'large'];
const MASTERS = ['any', 'Олена', 'Андрій', 'Марта'];
const MAX_QUANTITY = 10;

/**
 * Перевіряє заявку, рахує суму за цінами з бази (а не з браузера)
 * і зберігає запис разом з обраними послугами.
 */
function createBooking(array $input): array
{
    $data = validateBooking($input);
    $items = loadBookingItems($input['items'] ?? null);

    $subtotal = array_sum(array_map(static fn (array $item): int => $item['price'] * $item['quantity'], $items));
    $promoCode = strtoupper(trim((string) ($input['promoCode'] ?? '')));
    $percent = PROMO_CODES[$promoCode] ?? 0;
    $discount = (int) round($subtotal * $percent / 100);
    $total = $subtotal - $discount;

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $statement = $pdo->prepare(
            'INSERT INTO bookings (owner_name, phone, email, pet_name, pet_type, pet_size, visit_date,
                                   visit_time, master, comment, promo_code, subtotal, discount, total)
             VALUES (:owner_name, :phone, :email, :pet_name, :pet_type, :pet_size, :visit_date,
                     :visit_time, :master, :comment, :promo_code, :subtotal, :discount, :total)'
        );
        $statement->execute([
            ...$data,
            'promo_code' => $percent ? $promoCode : null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ]);
        $bookingId = (int) $pdo->lastInsertId();

        $itemStatement = $pdo->prepare(
            'INSERT INTO booking_items (booking_id, service_id, quantity, price)
             VALUES (:booking_id, :service_id, :quantity, :price)'
        );
        foreach ($items as $item) {
            $itemStatement->execute([
                'booking_id' => $bookingId,
                'service_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }

    return [
        'id' => $bookingId,
        'number' => sprintf('HV-%05d', $bookingId),
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total' => $total,
    ];
}

/** @return array<string, string|null> */
function validateBooking(array $input): array
{
    $text = static fn (string $key): string => trim((string) ($input[$key] ?? ''));
    $errors = [];

    $ownerName = $text('ownerName');
    if (!preg_match("/^[\\p{L}'’ʼ\\- ]{2,40}$/u", $ownerName)) {
        $errors['ownerName'] = 'Ім’я — від 2 до 40 літер';
    }

    $phone = $text('phone');
    $digits = preg_replace('/\D/', '', $phone);
    if (!preg_match('/^(380\d{9}|0\d{9})$/', $digits)) {
        $errors['phone'] = 'Телефон у форматі +380 XX XXX XX XX';
    }

    $email = $text('email');
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Некоректний email';
    }

    $petName = $text('petName');
    if (mb_strlen($petName) < 2 || mb_strlen($petName) > 20) {
        $errors['petName'] = 'Кличка — від 2 до 20 символів';
    }

    $petType = $text('petType');
    if (!in_array($petType, PET_TYPES, true)) {
        $errors['petType'] = 'Невідомий вид тварини';
    }

    $petSize = $text('petSize');
    if (!in_array($petSize, PET_SIZES, true)) {
        $errors['petSize'] = 'Невідома вага';
    }

    $date = $text('date');
    $visitDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$visitDate || $visitDate->format('Y-m-d') !== $date) {
        $errors['date'] = 'Дата у форматі РРРР-ММ-ДД';
    } elseif ($date < date('Y-m-d')) {
        $errors['date'] = 'Дата не може бути в минулому';
    } elseif ($visitDate->format('N') === '1') {
        $errors['date'] = 'У понеділок салон не працює';
    }

    $time = $text('time');
    if (!preg_match('/^(0\d|1\d|2[0-3]):[0-5]\d$/', $time) || $time < '09:00' || $time >= '20:00') {
        $errors['time'] = 'Час у межах 09:00–20:00';
    }

    $master = $text('master') ?: 'any';
    if (!in_array($master, MASTERS, true)) {
        $errors['master'] = 'Невідомий майстер';
    }

    $comment = $text('comment');
    if (mb_strlen($comment) > 300) {
        $errors['comment'] = 'Коментар — до 300 символів';
    }

    if ($errors) {
        throw new ValidationError('Перевірте дані запису', $errors);
    }

    return [
        'owner_name' => $ownerName,
        'phone' => $phone,
        'email' => $email ?: null,
        'pet_name' => $petName,
        'pet_type' => $petType,
        'pet_size' => $petSize,
        'visit_date' => $date,
        'visit_time' => $time,
        'master' => $master,
        'comment' => $comment ?: null,
    ];
}

/** Беремо назви й ціни послуг з бази за їхніми id. */
function loadBookingItems(mixed $items): array
{
    if (!is_array($items) || $items === []) {
        throw new ValidationError('Кошик порожній', ['items' => 'Додайте хоча б одну послугу']);
    }

    $quantities = [];
    foreach ($items as $item) {
        $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $quantity === false || $quantity < 1 || $quantity > MAX_QUANTITY) {
            throw new ValidationError('Некоректна позиція в кошику', ['items' => 'Некоректна позиція в кошику']);
        }
        $quantities[$id] = $quantity;
    }

    $placeholders = implode(',', array_fill(0, count($quantities), '?'));
    $statement = db()->prepare("SELECT id, name, price FROM services WHERE id IN ($placeholders)");
    $statement->execute(array_keys($quantities));
    $services = $statement->fetchAll();

    if (count($services) !== count($quantities)) {
        throw new ValidationError('У кошику є послуга, якої немає в каталозі', ['items' => 'Невідома послуга']);
    }

    return array_map(static fn (array $service): array => [
        'id' => (int) $service['id'],
        'name' => $service['name'],
        'price' => (int) $service['price'],
        'quantity' => $quantities[(int) $service['id']],
    ], $services);
}

/** Список записів — щоб перевірити, що заявки з сайту справді потрапляють у базу. */
function getBookings(): array
{
    $bookings = db()->query(
        'SELECT id, owner_name, phone, pet_name, pet_type, visit_date, visit_time, master,
                promo_code, total, created_at
         FROM bookings
         ORDER BY id DESC'
    )->fetchAll();

    $itemsStatement = db()->prepare(
        'SELECT s.name, bi.quantity, bi.price
         FROM booking_items bi
         JOIN services s ON s.id = bi.service_id
         WHERE bi.booking_id = ?'
    );

    foreach ($bookings as &$booking) {
        $itemsStatement->execute([$booking['id']]);
        $booking['id'] = (int) $booking['id'];
        $booking['total'] = (int) $booking['total'];
        $booking['number'] = sprintf('HV-%05d', $booking['id']);
        $booking['items'] = $itemsStatement->fetchAll();
    }

    return $bookings;
}
