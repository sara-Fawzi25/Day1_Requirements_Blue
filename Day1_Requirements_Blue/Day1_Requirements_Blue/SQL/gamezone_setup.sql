-- انشاء قاعدة البيانات gamezone_new (نفس الاسم بالضبط في db.php وعندك بفايمماي ادمن)
CREATE DATABASE IF NOT EXISTS gamezone_new;
USE gamezone_new;

-- جدول orders (بحروف صغيرة، نفس اللي عندك): نفس الاعمدة المستخدمة في place-order.php
CREATE TABLE IF NOT EXISTS orders (
  OrderID INT AUTO_INCREMENT PRIMARY KEY,
  CustomerName VARCHAR(100) NOT NULL,
  Email VARCHAR(100) NOT NULL,
  Phone VARCHAR(10) NOT NULL,
  GameTitle VARCHAR(100) NOT NULL,
  Quantity INT NOT NULL,
  TotalPrice DECIMAL(8,2) NOT NULL,
  OrderDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول enquiries (بحروف صغيرة، نفس اللي عندك): نفس الاعمدة المستخدمة في send-enquiry.php
CREATE TABLE IF NOT EXISTS enquiries (
  EnquiryID INT AUTO_INCREMENT PRIMARY KEY,
  FullName VARCHAR(100) NOT NULL,
  Email VARCHAR(100) NOT NULL,
  Message TEXT NOT NULL,
  SentDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
