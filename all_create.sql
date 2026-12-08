-- #Steps 
-- #step 1: create a connection code
-- #Step 2: create a database and a table
-- #Step 3: create register.html page
-- #Step 4: create a register.php page
-- #Step 5: Style the page with CSS

CREATE DATABASE IF NOT EXISTS viraclothing;

USE viraclothing;

CREATE TABLE IF NOT EXISTS users (
id integer(6) auto_increment unique,
firstname varchar(20) not null,
lastname varchar(20) not null,
username varchar(10) not null,
email varchar(25) not null unique,
password varchar(15) not null,
primary key(username)
);