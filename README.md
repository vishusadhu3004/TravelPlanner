# Travel Planner — Smart Tours & Travels Management System

A complete PHP + MySQL web app: destination search, budget-based trip planning,
and booking for hotels, transport, local travel, and tour packages, with a full
admin panel.

## Setup (XAMPP / local PHP + MySQL)

1. Copy the `TravelPlanner1` folder into your web root:
   - XAMPP: `C:\xampp\htdocs\TravelPlanner1` (Windows) or `/Applications/XAMPP/htdocs/TravelPlanner1` (Mac)
2. Start Apache and MySQL in the XAMPP control panel.
3. Import the database:
   - Open phpMyAdmin → **Import** → choose `TravelPlanner1/database/schema.sql` → Go.
   - This creates the `travelplanner` database, all tables, and seed data.
4. Visit `http://localhost/TravelPlanner1/index.php`.

`includes/config.php` is already set for the default XAMPP MySQL login
(`root` / blank password). Edit it if your MySQL user/password differ.

## Test logins

| Role  | Username / Email              | Password    |
|-------|--------------------------------|-------------|
| User  | demo@travelplanner.com         | password123 |
| Admin | admin (at `/admin/login.php`)  | admin123    |

## Luxury redesign update

The homepage now uses a premium editorial travel layout with a full-width hero, destination photo grid, curated package cards, service links, and responsive mobile styling. Tour package and hotel listings also include destination imagery. Existing PHP/MySQL authentication, booking, checkout, user profile, trip planner, and admin-panel workflows have been retained.

- Destination photography is loaded from Unsplash while online.
- A local SVG fallback at `assets/images/destination-fallback.svg` is included if remote images cannot load.
- For best results, keep the computer connected to the internet while viewing the photo-rich pages.
- No database schema changes are required for this visual upgrade.

## What's included

**Public / user side**
- Home page with featured packages
- Register / Login / Logout
- Trip Planner — create a trip, set a budget, select hotels/transport/packages and see live budget vs. cost
- Hotels — search by destination & star rating, book a room
- Transport — search flights/trains/buses, book a ticket
- Local Travel — hire a cab/auto/SUV by the hour
- Tour Packages — browse and book ready-made itineraries
- Payments — simulated checkout (Credit Card / Debit Card / UPI / Net Banking)
- My Bookings — pay, cancel, download/print a receipt, leave feedback
- Profile — update contact details and travel budget

**Admin side** (`/admin/login.php`)
- Dashboard with key stats
- Manage Users, Hotels, Transport, Local Travel, Tour Packages, Bookings
- Customer Feedback review
- Reports (revenue, bookings by type, top destinations, monthly bookings)

## Notes

- Payments are simulated for demo purposes — no real payment gateway is called, and no card details are stored.
- All pages use the same design system defined in `assets/css/style.css` (and `admin.css` for the admin panel).


## Destination photography update
- The approved luxury homepage structure, typography and colours have been preserved.
- The homepage destination gallery now includes 19 destinations.
- Destination and featured package photography now selects images by destination name (including Hawa Mahal for Jaipur and Taj Mahal for Agra).
- Responsive package-card CSS has been refined.
- No database schema or booking/authentication logic was intentionally changed.

## Photo & data refresh
- All photos now come from one file: `includes/photos.php` (destinations, hotels, packages). Change a photo ID there and it updates everywhere.
- Hotels get a photo matched to their style (beach, palace, heritage, mountain, lake, boutique, city). Packages for the same place use different shots.
- If a photo fails to load, a backup photo is tried first, then the local SVG fallback.
- Homepage gallery now has 24 destinations; the homepage shows 6 featured packages.
- Existing database? Import `database/add_more_data.sql` once to add 25 hotels, 12 packages and 8 transport options. Fresh installs get them via `schema.sql`.

## Details pages, search & more places
- Every package and hotel card opens a details page (`modules/packages/details.php`, `modules/hotels/details.php`) with gallery, highlights, itinerary, amenities and a booking box.
- Destination pages (`modules/destination.php?name=Goa`) show things to do, packages and hotels for that place.
- `search.php` searches destinations, packages and hotels together; Packages and Hotels pages have budget/sort filters.
- 36 destinations are defined in `includes/destinations.php` (add a place by adding one line).
- Existing database? Import `database/add_more_data_2.sql` once (after `add_more_data.sql`). Adds 48 hotels and 24 packages.
