-- Run this only if you already imported schema.sql before `bookings` had
-- a `num_persons` column, and are seeing:
-- "Unknown column 'num_persons' in 'field list'"

USE travelplanner;

ALTER TABLE bookings
    ADD COLUMN num_persons INT NOT NULL DEFAULT 1 AFTER reference_id;
