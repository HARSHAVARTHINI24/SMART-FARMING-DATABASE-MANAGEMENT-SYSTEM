# Smart Farming Database Management System

A beginner-friendly DBMS mini-project built with PHP, MySQL, HTML, CSS and JavaScript.

## Modules
- Dashboard: displays total crop, fertilizer and irrigation records.
- Crop Management: Create, Read, Update and Delete crop records.
- Fertilizer Management: maintain fertilizer application records linked to crops.
- Irrigation Management: maintain irrigation records linked to crops.

## Requirements
- XAMPP (Apache + MySQL)
- A web browser
- Git (optional, for GitHub upload)

## Run the project using XAMPP
1. Extract this ZIP file.
2. Copy the `Smart_Farming_Database_Management_System` folder into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose this project's `database.sql`, and click **Import** / **Go**.
   - The SQL file creates the `smart_farming` database and its three tables.
6. Open `http://localhost/Smart_Farming_Database_Management_System/`.
7. Add a crop first. Then add fertilizer and irrigation records linked to that crop.

## Database tables
- `crops`
- `fertilizers` (foreign key to `crops`)
- `irrigation` (foreign key to `crops`)

Deleting a crop also deletes its related fertilizer and irrigation records because the foreign keys use `ON DELETE CASCADE`.

## Database connection
Default XAMPP credentials are configured in `db.php`:
- Host: `localhost`
- Username: `root`
- Password: blank
- Database: `smart_farming`

If your local MySQL password is different, edit `db.php`.

## Upload to GitHub
1. Sign in at https://github.com and create a **New repository**.
2. Repository name: `smart-farming-database-management-system`.
3. Choose Public or Private, then create the repository.
4. On the repository page, choose **Add file → Upload files**.
5. Extract the ZIP on your computer, open the project folder, and drag its files and folders into GitHub's upload area.
6. Add commit message `Initial project upload` and click **Commit changes**.

Do not upload database passwords, private credentials, or real personal/farm data. This starter project uses the default local XAMPP credentials.

## Academic project note
This is a local academic demonstration project. Before production use, add user authentication, CSRF protection, stronger validation, access controls, backups and deployment security.
