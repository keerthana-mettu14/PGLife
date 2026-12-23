# PG Life

Full-stack paying guest (PG) accommodation discovery and booking web application built for XAMPP (`C:\xampp\htdocs\PGLife`) with a MariaDB (`pglife`) backend.

## Key Features
- Custom authentication flows (signup, login, logout, session management)
- Multi-city property listings and search handling (including `"pg"`, `"pgs"`, and city phrase queries such as `"pg in hyderabad"`)
- Amenities mapping for seeded properties (`5`–`8`), gender filters, and rent sorting
- **Book Now** modal connected to the `bookings` backend endpoint
- User dashboard with profile editing and bookings history
- React listing implementation under `react-app/`

## Tech Stack
- **Backend:** PHP, MySQL / MariaDB
- **Frontend:** HTML, CSS, Bootstrap, jQuery, JavaScript, React (`react-app/`)
- **Server Environment:** XAMPP (Apache + MariaDB)

## Project Structure
- `index.php`, `property_list.php`, `property_detail.php`, `dashboard.php`, `logout.php`
- `api/` — JSON endpoints (`get_properties_by_city.php`, `login_submit.php`, `signup_submit.php`, `toggle_interested.php`, `book_property.php`, `edit_profile.php`)
- `includes/` — Database connection, header, footer, head links, auth modals
- `css/`, `js/`, `img/` — Stylesheets, scripts, amenities icons, and property photos
- `database/pglife.sql` — Database export for `pglife`
- `react-app/` — Companion React application source and build files

## Local Setup
1. Place the project at `C:\xampp\htdocs\PGLife`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin/`), create the `pglife` database, and import `database/pglife.sql`.
4. Visit `http://localhost/PGLife/`.
## Screen-shots
![Home Page](doc/screen-shots/home.png.png)
![login Page](doc/screen-shots/login.png.png)
![signup Page](doc/screen-shots/signup.png.png)
![list Page](doc/screen-shots/pglist.png.png)
![Dashboard](doc/screen-shots\dashboard1.png.png)
![Dashboard](doc/screen-shots/dashboard2.png.png)