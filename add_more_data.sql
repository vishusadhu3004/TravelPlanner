-- ============================================================
-- Extra hotels, tour packages and transport (run once on an existing DB)
-- phpMyAdmin -> select `travelplanner` -> Import this file.
-- Already included in schema.sql for fresh installs.
-- ============================================================
USE travelplanner;

INSERT INTO hotels (hotel_name, location, star_rating, room_type, price_per_night, availability) VALUES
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
('Amber Fort View Resort', 'Jaipur', 5, 'Fort View Suite', 11200.00, 5);

INSERT INTO tour_packages (package_name, destination, days, package_price, description, discount) VALUES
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
('Rajasthan Royal Circuit', 'Rajasthan', 7, 36999.00, 'Jaipur, Jodhpur and Udaipur with heritage hotel stays, fort tours and a desert camp night.', 12);

INSERT INTO transport (type, company_name, seat_number, source, destination, departure_time, price, available_seats) VALUES
('Flight', 'IndiGo', '12A', 'Delhi', 'Udaipur', '2026-09-22 08:10:00', 4600.00, 30),
('Train', 'Gatimaan Express', 'C1-08', 'Delhi', 'Agra', '2026-09-18 08:10:00', 1250.00, 55),
('Flight', 'Air India', '6C', 'Mumbai', 'Kochi', '2026-09-25 11:30:00', 5100.00, 34),
('Flight', 'Vistara', '10F', 'Delhi', 'Srinagar', '2026-09-28 06:45:00', 6400.00, 28),
('Flight', 'IndiGo', '8D', 'Delhi', 'Leh', '2026-10-02 06:00:00', 7200.00, 26),
('Flight', 'Air India', '15B', 'Chennai', 'Port Blair', '2026-10-05 09:20:00', 8300.00, 30),
('Train', 'Vande Bharat', 'C3-21', 'Delhi', 'Varanasi', '2026-09-30 06:00:00', 1750.00, 60),
('Bus', 'Himachal Volvo', 'B9', 'Delhi', 'Shimla', '2026-10-08 21:30:00', 950.00, 40);
