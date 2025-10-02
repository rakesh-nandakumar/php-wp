PHP Classified Ads System
Installation & Setup
1. Download and Extract the Project

Unzip the project file into your desired location. Then open the folder (for example php-test).

2. Database Setup

Create a new database named classified_ads.

Optionally, create a new database user called classified_user with a password (or you can use the default root user).

Give that user full privileges on the classified_ads database.

Next, update the database connection settings inside the file configdatabase.php with your host, database name, username, and password.

3. Initialize Database with Sample Data

Run the setup_dummy_data.php script in your browser. This will

Create the advertisements table

Create the users table

Insert 6 sample advertisements (4 published, 1 draft, 1 suspended)

Create a default admin user

4. Start the Application

You have two options

Option A Using PHP built-in server
Run php -S localhost8000 and open httplocalhost8000 in your browser.

Option B Using Apache or Nginx
Place the project in your web server’s document root and configure the virtual host as needed.

Default Admin Login

URL httplocalhost8000index.phppage=admin

Username admin

Password admin123

Usage Guide
For Visitors (Public)

Open the homepage to see all published advertisements.

Use the search box in the header to look for ads.

Click on any advertisement to view full details including opening hours.

For Administrators

Log in via index.phppage=admin using the admin credentials.

On the dashboard, you can view all advertisements with their statuses.

Create new ads using the Create New Advertisement option.

Change the status of ads between Draft, Published, or Suspended.

Edit or delete ads using the action buttons.

Update your admin profile and password from the profile section.

Advertisement Statuses

Draft → Not visible to the public, still being prepared.

Published → Visible to everyone.

Suspended → Temporarily hidden from the public.

Configuration

Site configuration is found in configenv.php. There you can change things like site name, admin email, and debug mode.

Database credentials should be updated in configdatabase.php depending on your environment.