CREATE DATABASE IF NOT EXISTS task_management;
USE task_management;
CREATE TABLE admin(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50),password VARCHAR(50));
INSERT INTO admin(username,password) VALUES('admin','admin123');
CREATE TABLE task(task_id INT AUTO_INCREMENT PRIMARY KEY,employee VARCHAR(100),title VARCHAR(200),status VARCHAR(50));