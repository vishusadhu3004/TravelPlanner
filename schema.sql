-- ============================================================
-- TRAVEL PLANNER — Smart Tours & Travels Management System
-- Full database schema + seed data
-- Import via phpMyAdmin, or: mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS travelplanner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelplanner;

-- Drop in FK-safe order first, so re-running this file always gives a clean,
-- up-to-date set of tables (fixes "Unknown column" errors from older imports).
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS hotels;
DROP TABLE IF EXISTS transport;
DROP TABLE IF EXISTS local_travel;
DROP TABLE IF EXISTS tour_packages;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admin;

-- ---------------- Users ----------------
CREATE TABLE IF NOT EXISTS users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120)   NOT NULL,
    email       VARCHAR(150)   NOT NULL UNIQUE,
    password    VARCHAR(255)   NOT NULL,
    phone       VARCHAR(20)    DEFAULT '',
    address     VARCHAR(255)   DEFAULT '',
    budget      DECIMAL(12,2)  DEFAULT 0,
    role        VARCHAR(20)    DEFAULT 'user',
    created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------- Admin ----------------
CREATE TABLE IF NOT EXISTS admin (
    admin_id    INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(60)    NOT NULL UNIQUE,
    password    VARCHAR(255)   NOT NULL
) ENGINE=InnoDB;

-- ---------------- Trips (Trip Planner) ----------------
CREATE TABLE IF NOT EXISTS trips (
    trip_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    destination   VARCHAR(120) NOT NULL,
    start_date    DATE NOT NULL,
    end_date      DATE NOT NULL,
    total_budget  DECIMAL(12,2) DEFAULT 0,
    total_cost    DECIMAL(12,2) DEFAULT 0,
    duration      INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------- Hotels ----------------
CREATE TABLE IF NOT EXISTS hotels (
    hotel_id        INT AUTO_INCREMENT PRIMARY KEY,
    hotel_name      VARCHAR(150) NOT NULL,
    location        VARCHAR(120) NOT NULL,
    star_rating     INT DEFAULT 3,
    room_type       VARCHAR(80)  DEFAULT '',
    price_per_night DECIMAL(12,2) NOT NULL,
    availability    INT DEFAULT 0
) ENGINE=InnoDB;

-- ---------------- Transport ----------------
CREATE TABLE IF NOT EXISTS transport (
    transport_id     INT AUTO_INCREMENT PRIMARY KEY,
    type             VARCHAR(20)  NOT NULL, -- Flight / Train / Bus
    company_name     VARCHAR(120) DEFAULT '',
    seat_number      VARCHAR(20)  DEFAULT '',
    source            VARCHAR(120) NOT NULL,
    destination      VARCHAR(120) NOT NULL,
    departure_time   DATETIME NULL,
    price            DECIMAL(12,2) NOT NULL,
    available_seats  INT DEFAULT 0
) ENGINE=InnoDB;

-- ---------------- Local Travel ----------------
CREATE TABLE IF NOT EXISTS local_travel (
    vehicle_id     INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_type   VARCHAR(80)  NOT NULL, -- Cab / Auto / Bike / SUV
    driver_name    VARCHAR(120) DEFAULT '',
    contact_no     VARCHAR(20)  DEFAULT '',
    vehicle_number VARCHAR(30)  DEFAULT '',
    location       VARCHAR(120) NOT NULL,
    rent_per_hour  DECIMAL(12,2) NOT NULL,
    availability   INT DEFAULT 1
) ENGINE=InnoDB;

-- ---------------- Tour Packages ----------------
CREATE TABLE IF NOT EXISTS tour_packages (
    package_id     INT AUTO_INCREMENT PRIMARY KEY,
    package_name   VARCHAR(150) NOT NULL,
    destination    VARCHAR(120) NOT NULL,
    days           INT DEFAULT 1,
    package_price  DECIMAL(12,2) NOT NULL,
    description    TEXT,
    discount       DECIMAL(5,2) DEFAULT 0
) ENGINE=InnoDB;

-- ---------------- Bookings ----------------
CREATE TABLE IF NOT EXISTS bookings (
    booking_id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    booking_type    VARCHAR(20) NOT NULL, -- Hotel / Transport / LocalTravel / TourPackage
    reference_id    INT NOT NULL,
    num_persons     INT NOT NULL DEFAULT 1,
    booking_date    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount    DECIMAL(12,2) NOT NULL,
    payment_status  VARCHAR(20) DEFAULT 'Pending',   -- Pending / Paid / Refunded
    booking_status  VARCHAR(20) DEFAULT 'Confirmed', -- Confirmed / Cancelled / Completed
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------- Payments ----------------
CREATE TABLE IF NOT EXISTS payments (
    payment_id      INT AUTO_INCREMENT PRIMARY KEY,
    booking_id      INT NOT NULL,
    payment_method  VARCHAR(40) NOT NULL, -- Credit Card / Debit Card / UPI / Net Banking
    transaction_id  VARCHAR(60) NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    payment_date    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status  VARCHAR(20) DEFAULT 'Success', -- Success / Refunded / Failed
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------- Feedback ----------------
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    booking_id   INT NOT NULL,
    rating       INT DEFAULT 5,
    comment      TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default admin login -> username: admin  password: admin123
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$p7RmNCmWtqQZvzzAW08dFeUk7T48G7PqJ4vwJJvM0wpXp/qn5N3G2');

-- Sample user login -> email: demo@travelplanner.com  password: password123
INSERT INTO users (name, email, password, phone, address, budget, role) VALUES
('Demo User', 'demo@travelplanner.com', '$2y$10$umtdpxUc66czaGGPlJYZM.Wkxs9uU184HZ6KWS2s3Fc3dUHmV4TTW', '9876500000', 'Ahmedabad, Gujarat', 25000, 'user');

-- Hotels
INSERT INTO hotels (hotel_name, location, star_rating, room_type, price_per_night, availability) VALUES
('Seashell Resort', 'Goa', 4, 'Deluxe Room', 4200.00, 12),
('Anjuna Beach Villas', 'Goa', 3, 'Standard Room', 2600.00, 20),
('Grand Panjim Palace', 'Goa', 5, 'Suite', 8500.00, 6),
('Manali Pine Retreat', 'Manali', 4, 'Deluxe Room', 3200.00, 15),
('Solang Valley Cottages', 'Manali', 3, 'Cottage', 2400.00, 10),
('Snow Peak Heights', 'Manali', 5, 'Suite', 7200.00, 5),
('Jaipur Heritage Haveli', 'Jaipur', 4, 'Deluxe Room', 3600.00, 14),
('Pink City Inn', 'Jaipur', 3, 'Standard Room', 2100.00, 18),
('Rambagh Boutique Stay', 'Jaipur', 5, 'Royal Suite', 9800.00, 4),
('Taj Lakefront Palace', 'Udaipur', 5, 'Lake View Suite', 15500.00, 5),
('Udai Haveli Heritage Stay', 'Udaipur', 4, 'Heritage Room', 5200.00, 10),
('Pichola Boutique Inn', 'Udaipur', 3, 'Standard Room', 2800.00, 14),
('Taj View Grand', 'Agra', 5, 'Deluxe Suite', 11800.00, 7),
('Mughal Heritage Haveli', 'Agra', 4, 'Heritage Room', 4300.00, 12),
('Fatehabad Budget Inn', 'Agra', 3, 'Standard Room', 2200.00, 18),
('Backwater Houseboat Resort', 'Kerala', 4, 'Houseboat Cabin', 6800.00, 8),
('Munnar Tea Valley Resort', 'Kerala', 4, 'Deluxe Room', 4600.00, 12),
('Kovalam Beach Retreat', 'Kerala', 5, 'Sea View Suite', 9400.00, 6),
('Dal Lake Houseboat Palace', 'Kashmir', 4, 'Houseboat Suite', 5600.00, 9),
('Gulmarg Snow Lodge', 'Kashmir', 4, 'Deluxe Room', 6100.00, 8),
('Srinagar Valley Residency', 'Kashmir', 3, 'Standard Room', 2900.00, 15),
('Pangong Lake Camp', 'Ladakh', 3, 'Luxury Tent', 4800.00, 10),
('Leh Himalayan Retreat', 'Ladakh', 4, 'Deluxe Room', 6400.00, 9),
('Havelock Beach Resort', 'Andaman', 4, 'Beach Cottage', 7200.00, 10),
('Port Blair Bay Hotel', 'Andaman', 3, 'Standard Room', 3100.00, 16),
('Ganga Ghat Heritage Haveli', 'Varanasi', 4, 'Ghat View Room', 4100.00, 10),
('Kashi Boutique Stay', 'Varanasi', 3, 'Standard Room', 2300.00, 14),
('Rishikesh Riverside Camp', 'Rishikesh', 3, 'Riverside Cottage', 3200.00, 12),
('Himalayan Yoga Retreat', 'Rishikesh', 4, 'Deluxe Room', 5100.00, 8),
('Tea Estate Mountain Lodge', 'Darjeeling', 4, 'Deluxe Room', 4700.00, 9),
('Shimla Cedar Heights', 'Shimla', 4, 'Deluxe Room', 4200.00, 11),
('Candolim Palm Resort', 'Goa', 4, 'Pool Villa', 7600.00, 8),
('Mall Road Pine Residency', 'Manali', 3, 'Standard Room', 2700.00, 13),
('Amber Fort View Resort', 'Jaipur', 5, 'Fort View Suite', 11200.00, 5),
('Ubud Jungle Villas', 'Bali', 5, 'Pool Villa', 14500.00, 6),
('Seminyak Beach Resort', 'Bali', 4, 'Deluxe Room', 9200.00, 10),
('Lake Lucerne Grand Hotel', 'Switzerland', 5, 'Lake View Suite', 38000.00, 4),
('Interlaken Alpine Lodge', 'Switzerland', 4, 'Deluxe Room', 21000.00, 8),
('Marina Skyline Hotel', 'Dubai', 5, 'Skyline Suite', 22000.00, 6),
('Deira Creek Residency', 'Dubai', 3, 'Standard Room', 7800.00, 14),
('Marina Bay Grand', 'Singapore', 5, 'Bay View Suite', 26000.00, 5),
('Chinatown Boutique Hotel', 'Singapore', 3, 'Standard Room', 9800.00, 12),
('Seine Riverside Palace', 'Paris', 5, 'Eiffel View Suite', 45000.00, 4),
('Montmartre Boutique Hotel', 'Paris', 4, 'Deluxe Room', 22000.00, 8),
('Thames Royal Hotel', 'London', 5, 'Deluxe Suite', 40000.00, 5),
('Kensington Garden Inn', 'London', 3, 'Standard Room', 17000.00, 10),
('Shinjuku Skyline Hotel', 'Tokyo', 4, 'Deluxe Room', 19000.00, 9),
('Asakusa Heritage Inn', 'Tokyo', 3, 'Standard Room', 11000.00, 12),
('Bosphorus Palace Hotel', 'Istanbul', 5, 'Sea View Suite', 17500.00, 6),
('Sultanahmet Boutique Stay', 'Istanbul', 3, 'Standard Room', 7200.00, 12),
('Kathmandu Heritage Palace', 'Nepal', 4, 'Deluxe Room', 5600.00, 10),
('Pokhara Lakeside Lodge', 'Nepal', 3, 'Lake View Room', 3800.00, 12),
('Coral Overwater Villas', 'Maldives', 5, 'Overwater Villa', 48000.00, 4),
('Island Beach Retreat', 'Maldives', 4, 'Beach Villa', 26000.00, 6),
('Oia Cliffside Suites', 'Santorini', 5, 'Caldera Suite', 32000.00, 4),
('Fira Whitewash Boutique', 'Santorini', 4, 'Cave Room', 19000.00, 7),
('Phuket Beach Resort', 'Thailand', 4, 'Sea View Room', 8200.00, 12),
('Bangkok Riverside Hotel', 'Thailand', 4, 'Deluxe Room', 7400.00, 10),
('Golden Fort Haveli', 'Jaisalmer', 4, 'Heritage Room', 5400.00, 9),
('Dune Desert Camp', 'Jaisalmer', 3, 'Luxury Tent', 4200.00, 12),
('Golden Temple View Inn', 'Amritsar', 3, 'Standard Room', 3200.00, 14),
('Heritage Punjab Palace', 'Amritsar', 4, 'Deluxe Room', 5600.00, 9),
('White Desert Tent Resort', 'Kutch', 4, 'Luxury Tent', 6800.00, 10),
('Bhuj Heritage Stay', 'Kutch', 3, 'Standard Room', 3000.00, 12),
('Gangtok Himalayan Resort', 'Sikkim', 4, 'Deluxe Room', 5200.00, 10),
('Pelling Mountain Lodge', 'Sikkim', 3, 'Valley View Room', 3400.00, 12),
('Shillong Cloud Resort', 'Meghalaya', 4, 'Deluxe Room', 4800.00, 10),
('Cherrapunji Valley Cottages', 'Meghalaya', 3, 'Cottage', 3200.00, 12),
('Coffee Estate Retreat', 'Coorg', 4, 'Plantation Cottage', 6200.00, 8),
('Misty Hills Resort', 'Coorg', 3, 'Deluxe Room', 3900.00, 12),
('French Quarter Boutique Stay', 'Pondicherry', 4, 'Heritage Room', 5800.00, 9),
('Seaside Promenade Hotel', 'Pondicherry', 3, 'Sea View Room', 3600.00, 12),
('Palace Heritage Hotel', 'Mysore', 4, 'Heritage Room', 5100.00, 10),
('Chamundi Hills Inn', 'Mysore', 3, 'Standard Room', 2600.00, 14),
('Hampi Boulder Resort', 'Hampi', 3, 'Cottage', 3400.00, 10),
('Tungabhadra Riverside Stay', 'Hampi', 3, 'Standard Room', 2800.00, 12),
('Nilgiri Tea Estate Lodge', 'Ooty', 4, 'Deluxe Room', 5400.00, 9),
('Lakeview Hill Resort', 'Ooty', 3, 'Lake View Room', 3300.00, 12),
('Gir Jungle Lodge', 'Gir', 4, 'Safari Cottage', 6600.00, 8),
('Lion Trail Resort', 'Gir', 3, 'Standard Room', 3800.00, 12),
('Marine Drive Grand', 'Mumbai', 5, 'Sea View Suite', 16500.00, 6),
('Colaba Heritage Inn', 'Mumbai', 3, 'Standard Room', 5200.00, 12);

-- Transport
INSERT INTO transport (type, company_name, seat_number, source, destination, departure_time, price, available_seats) VALUES
('Flight', 'IndiGo', '14C', 'Ahmedabad', 'Goa', '2026-09-10 07:30:00', 5200.00, 40),
('Flight', 'Air India', '9A', 'Delhi', 'Goa', '2026-09-10 09:15:00', 6100.00, 35),
('Train', 'Konkan Railway', 'S4-22', 'Mumbai', 'Goa', '2026-09-09 21:00:00', 950.00, 60),
('Bus', 'Neeta Travels', 'B12', 'Pune', 'Goa', '2026-09-09 22:30:00', 800.00, 45),
('Flight', 'SpiceJet', '7B', 'Delhi', 'Manali', '2026-09-15 08:00:00', 4800.00, 30),
('Bus', 'HRTC Volvo', 'B3', 'Chandigarh', 'Manali', '2026-09-14 23:00:00', 700.00, 40),
('Train', 'Kalka Shatabdi', 'C1-10', 'Delhi', 'Chandigarh', '2026-09-14 07:20:00', 850.00, 50),
('Flight', 'Vistara', '11D', 'Mumbai', 'Jaipur', '2026-09-20 10:45:00', 4300.00, 32),
('Train', 'Ajmer Shatabdi', 'C2-15', 'Delhi', 'Jaipur', '2026-09-20 06:10:00', 1100.00, 55),
('Bus', 'RSRTC Volvo', 'B7', 'Delhi', 'Jaipur', '2026-09-19 23:30:00', 650.00, 45),
('Flight', 'IndiGo', '12A', 'Delhi', 'Udaipur', '2026-09-22 08:10:00', 4600.00, 30),
('Train', 'Gatimaan Express', 'C1-08', 'Delhi', 'Agra', '2026-09-18 08:10:00', 1250.00, 55),
('Flight', 'Air India', '6C', 'Mumbai', 'Kochi', '2026-09-25 11:30:00', 5100.00, 34),
('Flight', 'Vistara', '10F', 'Delhi', 'Srinagar', '2026-09-28 06:45:00', 6400.00, 28),
('Flight', 'IndiGo', '8D', 'Delhi', 'Leh', '2026-10-02 06:00:00', 7200.00, 26),
('Flight', 'Air India', '15B', 'Chennai', 'Port Blair', '2026-10-05 09:20:00', 8300.00, 30),
('Train', 'Vande Bharat', 'C3-21', 'Delhi', 'Varanasi', '2026-09-30 06:00:00', 1750.00, 60),
('Bus', 'Himachal Volvo', 'B9', 'Delhi', 'Shimla', '2026-10-08 21:30:00', 950.00, 40);

-- Local Travel
INSERT INTO local_travel (vehicle_type, driver_name, contact_no, vehicle_number, location, rent_per_hour, availability) VALUES
('Cab', 'Rakesh Naik', '9822011122', 'GA-01-AB-1234', 'Goa', 350.00, 1),
('Scooter', 'Self-drive', '9822011199', 'GA-02-CD-4321', 'Goa', 150.00, 1),
('SUV', 'Manoj Thakur', '9418022233', 'HP-33-EF-5678', 'Manali', 550.00, 1),
('Cab', 'Suresh Chand', '9418099887', 'HP-33-GH-8765', 'Manali', 400.00, 1),
('Auto', 'Ramesh Yadav', '9414055667', 'RJ-14-IJ-2468', 'Jaipur', 200.00, 1),
('Cab', 'Vijay Singh', '9414077889', 'RJ-14-KL-1357', 'Jaipur', 380.00, 1);

-- Tour Packages
INSERT INTO tour_packages (package_name, destination, days, package_price, description, discount) VALUES
('Goa Beach Getaway', 'Goa', 4, 14999.00, 'Beaches, water sports, sunset cruise, and North Goa nightlife — all included with breakfast.', 15),
('Goa Heritage & Coast', 'Goa', 5, 18999.00, 'Old Goa churches, spice plantations, and South Goa beaches with a guided tour.', 10),
('Manali Snow Adventure', 'Manali', 5, 21999.00, 'Solang Valley, Rohtang Pass, river rafting, and cozy mountain-view stays.', 12),
('Manali Honeymoon Special', 'Manali', 4, 19999.00, 'Romantic cottage stay, candlelight dinner, and private valley sightseeing.', 20),
('Jaipur Royal Trail', 'Jaipur', 3, 12999.00, 'Amber Fort, City Palace, Hawa Mahal, and a traditional Rajasthani dinner.', 8),
('Jaipur Desert & Culture', 'Jaipur', 4, 16999.00, 'Heritage forts, local bazaars, camel safari, and folk performances.', 10),
('Udaipur Lakes & Palaces', 'Udaipur', 4, 17999.00, 'Lake Pichola sunset boat ride, City Palace, Saheliyon Ki Bari and a royal Rajasthani dinner.', 10),
('Agra Taj Mahal Sunrise', 'Agra', 3, 11999.00, 'Taj Mahal at sunrise, Agra Fort, Mehtab Bagh sunset point and Fatehpur Sikri.', 8),
('Kerala Backwaters Bliss', 'Kerala', 5, 22999.00, 'Alleppey houseboat stay, Munnar tea gardens, Kovalam beach and an Ayurvedic spa session.', 12),
('Kashmir Paradise Escape', 'Kashmir', 6, 27999.00, 'Dal Lake shikara ride, Gulmarg gondola, Pahalgam valley and Mughal gardens.', 15),
('Ladakh Adventure Circuit', 'Ladakh', 7, 32999.00, 'Pangong Lake, Nubra Valley, Khardung La and Leh monasteries with a guided circuit.', 10),
('Andaman Island Escape', 'Andaman', 5, 26999.00, 'Radhanagar Beach, Havelock snorkelling, Cellular Jail light show and Ross Island.', 12),
('Varanasi Spiritual Journey', 'Varanasi', 3, 9999.00, 'Ganga aarti, sunrise boat ride on the ghats, Sarnath and old-city food walk.', 5),
('Rishikesh Rafting & Yoga', 'Rishikesh', 4, 13999.00, 'White-water rafting, riverside yoga sessions, Laxman Jhula and Beatles Ashram.', 10),
('Darjeeling Tea & Toy Train', 'Darjeeling', 4, 16999.00, 'Tiger Hill sunrise, toy train ride, tea estate tour and Himalayan Mountaineering Institute.', 8),
('Shimla Hill Station Retreat', 'Shimla', 4, 14999.00, 'Mall Road, Kufri snow point, Jakhu Temple and a scenic toy train ride.', 10),
('Goa Luxury Villa Break', 'Goa', 4, 24999.00, 'Private pool villa, sunset cruise, spice plantation lunch and beach club evening.', 10),
('Rajasthan Royal Circuit', 'Rajasthan', 7, 36999.00, 'Jaipur, Jodhpur and Udaipur with heritage hotel stays, fort tours and a desert camp night.', 12),
('Bali Island Escape', 'Bali', 5, 54999.00, 'Ubud rice terraces, Tanah Lot sunset, Uluwatu temple, beach club evening and a private villa stay.', 10),
('Swiss Alps Dream', 'Switzerland', 7, 189999.00, 'Interlaken, Jungfraujoch, Lucerne, Zermatt and scenic trains through the Alps.', 8),
('Dubai Luxury Break', 'Dubai', 5, 64999.00, 'Burj Khalifa, desert safari with BBQ dinner, dhow cruise and Palm Jumeirah.', 12),
('Singapore City Lights', 'Singapore', 5, 69999.00, 'Gardens by the Bay, Sentosa, Night Safari and Marina Bay skyline views.', 10),
('Paris Romance', 'Paris', 6, 149999.00, 'Eiffel Tower, Louvre, Seine cruise, Montmartre and a day at Versailles.', 8),
('London Classic Break', 'London', 6, 139999.00, 'Tower of London, Buckingham Palace, London Eye and a Thames cruise.', 8),
('Tokyo Culture & Neon', 'Tokyo', 6, 129999.00, 'Senso-ji, Shibuya, Meiji Shrine and a Mount Fuji day trip.', 10),
('Istanbul Two Continents', 'Istanbul', 6, 89999.00, 'Hagia Sophia, Blue Mosque, Grand Bazaar and a Bosphorus cruise.', 10),
('Nepal Himalayan Journey', 'Nepal', 5, 34999.00, 'Kathmandu temples, Pokhara lakeside and a sunrise at Sarangkot.', 10),
('Maldives Overwater Escape', 'Maldives', 5, 89999.00, 'Overwater villa, snorkelling, sandbank picnic and sunset dolphin cruise.', 12),
('Santorini Sunsets', 'Santorini', 6, 119999.00, 'Oia sunset, caldera cruise, wine tasting and black-sand beaches.', 8),
('Thailand Island Hopper', 'Thailand', 5, 49999.00, 'Bangkok temples, Phi Phi islands, James Bond Island and Thai cooking class.', 12),
('Jaisalmer Desert Nights', 'Jaisalmer', 4, 17999.00, 'Golden fort, Sam dunes, camel safari and an evening of folk music under the stars.', 10),
('Amritsar Golden Trail', 'Amritsar', 3, 10999.00, 'Golden Temple, Wagah Border ceremony, Jallianwala Bagh and a Punjabi food trail.', 5),
('Rann of Kutch Utsav', 'Kutch', 4, 15999.00, 'White desert at full moon, Kala Dungar, handicraft villages and tent stay.', 10),
('Sikkim Himalayan Trail', 'Sikkim', 6, 28999.00, 'Gangtok, Tsomgo Lake, Nathula Pass, Pelling and Kanchenjunga views.', 10),
('Meghalaya Cloud Country', 'Meghalaya', 6, 26999.00, 'Living root bridges, Dawki river, Cherrapunji falls and Mawlynnong village.', 10),
('Coorg Coffee Escape', 'Coorg', 4, 14999.00, 'Coffee plantation walks, Abbey Falls, Dubare elephant camp and misty viewpoints.', 8),
('Pondicherry French Getaway', 'Pondicherry', 4, 13999.00, 'French Quarter walks, Auroville, seaside cafés and Paradise Beach.', 8),
('Mysore Royal Heritage', 'Mysore', 3, 11999.00, 'Mysore Palace, Chamundi Hills, Brindavan Gardens and Devaraja Market.', 5),
('Hampi Ruins & Boulders', 'Hampi', 4, 12999.00, 'Virupaksha and Vittala temples, sunset at Hemakuta and a coracle ride.', 5),
('Ooty Hills & Toy Train', 'Ooty', 4, 13999.00, 'Nilgiri toy train, tea factory visit, botanical gardens and Ooty Lake.', 8),
('Gir Lion Safari', 'Gir', 3, 12999.00, 'Jeep safari in Gir National Park, Devaliya Safari Park and Somnath Temple.', 5),
('Mumbai City Break', 'Mumbai', 4, 16999.00, 'Gateway of India, Marine Drive, Elephanta Caves and a street-food trail.', 8);
