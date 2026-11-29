-- Run this only if you already imported schema.sql before local_travel had
-- a `location` column, and are seeing:
-- "Unknown column 'location' in 'order clause'"

USE travelplanner;

ALTER TABLE local_travel
    ADD COLUMN location VARCHAR(120) NOT NULL DEFAULT '' AFTER vehicle_number;

-- Optional: backfill the seed rows with a location if they're still empty
UPDATE local_travel SET location = 'Goa'    WHERE vehicle_number IN ('GA-01-AB-1234','GA-02-CD-4321') AND location = '';
UPDATE local_travel SET location = 'Manali' WHERE vehicle_number IN ('HP-33-EF-5678','HP-33-GH-8765') AND location = '';
UPDATE local_travel SET location = 'Jaipur' WHERE vehicle_number IN ('RJ-14-IJ-2468','RJ-14-KL-1357') AND location = '';
