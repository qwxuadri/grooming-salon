PRAGMA foreign_keys = ON;

CREATE TABLE categories (
    id         INTEGER PRIMARY KEY,
    name       TEXT    NOT NULL UNIQUE,
    sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE services (
    id          INTEGER PRIMARY KEY,
    category_id INTEGER NOT NULL REFERENCES categories (id),
    name        TEXT    NOT NULL,
    description TEXT    NOT NULL,
    price       INTEGER NOT NULL CHECK (price > 0),
    duration    INTEGER NOT NULL DEFAULT 0 CHECK (duration >= 0),
    pet         TEXT    NOT NULL CHECK (pet IN ('dog', 'cat', 'all')),
    badge       TEXT,
    image       TEXT    NOT NULL,
    sort_order  INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE bookings (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    owner_name  TEXT    NOT NULL,
    phone       TEXT    NOT NULL,
    email       TEXT,
    pet_name    TEXT    NOT NULL,
    pet_type    TEXT    NOT NULL CHECK (pet_type IN ('dog', 'cat')),
    pet_size    TEXT    NOT NULL,
    visit_date  TEXT    NOT NULL,
    visit_time  TEXT    NOT NULL,
    master      TEXT    NOT NULL,
    comment     TEXT,
    promo_code  TEXT,
    subtotal    INTEGER NOT NULL,
    discount    INTEGER NOT NULL DEFAULT 0,
    total       INTEGER NOT NULL,
    created_at  TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE booking_items (
    booking_id INTEGER NOT NULL REFERENCES bookings (id) ON DELETE CASCADE,
    service_id INTEGER NOT NULL REFERENCES services (id),
    quantity   INTEGER NOT NULL CHECK (quantity BETWEEN 1 AND 10),
    price      INTEGER NOT NULL,
    PRIMARY KEY (booking_id, service_id)
);
