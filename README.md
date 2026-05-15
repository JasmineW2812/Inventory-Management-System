# Individual Project 

## Inventory Management System
A system for tracking stock in multiple branches and process customer purchases.
This system works on laptops and medium sized portable devices for staff members.

For customers the system is able to run on both laptops and phones

<ins>**Requirements**</ins>

To run this project, ensure the following tools are installed:
- Visual studio code
- Xampp
- Laravel
- Composer

## Setup Guide
<ins>**Clone the Repository**</ins>

Clone the project into your xampp/htdocs folder using the following link 

`https://github.com/JasmineW2812/IndividualProject.git`

<ins>**Install Composer**</ins>

https://getcomposer.org/Composer-Setup.exe

Run the following scripts in your terminal:

`php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"`

`php -r "if (hash_file('sha384', 'composer-setup.php') === 'dac665fdc30fdd8ec78b38b9800061b4150413ff2e3b6f88543c636f7cd84f6db9189d43a81e5503cda447da73c7e5b6') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"`

`php composer-setup.php`

`php -r "unlink('composer-setup.php');"`

`php composer.phar`

<ins>**Install laravel**</ins>

Install the Laravel installer globally:

`composer global require laravel/installer`

If you encounter any issue with installing the laravel packages:

1. Locate and edit the php.ini file in your xampp folder (e.g, C:\xampp\php\php.ini)
2. Change the following line:
`;extension=zip` to
` extension=zip `

<ins>**Configure Environment Variables**</ins>

1. Open System Properties → Advanced → Environment Variables
2. Under System variables, find Path and click Edit
3. Add the following paths
   - `PHP C:\xampp\php`
   
   - `Composer C:\Users\<YourUsername>\AppData\Roaming\Composer\vendor\bin)`
5. Add each path on a new line
6. You may need to restart your computer

<ins>**Project Setup**</ins>
1. In the terminal write the following commands to:

C:\xampp\htdocs\InvdividualProject

`cd my-app`

2. Install dependencies:
   
`composer install`

3. Rename the `.env.example` file to `.env`

4. Generate the application key:
   
`php artisan key:generate`

## Run the Application

Start the Laravel server

`php artisan serv`

Access the website at

http://localhost:8000/login

Logins for staff members

| Staff Member | Email | Password |
| :---         |     :---:      |          ---: |
| Admin   | admin@gmail.com     | 11111111    |
| Inventory Manager    | inv@gmail.com       | 11111111      |
| Cashier    | cashier@gmail.com       | 11111111      |

To view the customer pages a login is not required:

http://localhost:8000/customer-home










