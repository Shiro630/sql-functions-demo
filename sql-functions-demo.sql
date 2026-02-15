-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2026 at 02:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sql-functions-demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_title` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `region` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `fax` varchar(20) DEFAULT NULL,
  `customer_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `company_name`, `contact_name`, `contact_title`, `address`, `city`, `region`, `postal_code`, `country`, `phone`, `fax`, `customer_type`) VALUES
(1, 'Tech Solutions Inc', 'Thomas Chen', 'Purchasing Manager', '123 Main St', 'San Francisco', 'CA', '94105', 'USA', '555-1001', NULL, 'Corporate'),
(2, 'Global Enterprises', 'Patricia White', 'CEO', '456 Oak Ave', 'New York', 'NY', '10001', 'USA', '555-1002', NULL, 'Corporate'),
(3, 'Startup Hub', 'Kevin Zhang', 'Founder', '789 Market St', 'Austin', 'TX', '78701', 'USA', '555-1003', NULL, 'Startup'),
(4, 'Retail World', 'Amanda Black', 'Store Manager', '321 Pine Rd', 'Chicago', 'IL', '60601', 'USA', '555-1004', NULL, 'Retail'),
(5, 'Education Plus', 'Dr. Richard Gray', 'Director', '654 College Blvd', 'Boston', 'MA', '02108', 'USA', '555-1005', NULL, 'Education'),
(6, 'Healthcare Systems', 'Laura Green', 'IT Director', '987 Medical Dr', 'Los Angeles', 'CA', '90001', 'USA', '555-1006', NULL, 'Healthcare'),
(7, 'Government Agency', 'William Brown', 'Procurement', '147 Federal Pl', 'Washington', 'DC', '20001', 'USA', '555-1007', NULL, 'Government'),
(8, 'Non-Profit Org', 'Susan Clark', 'Operations', '258 Charity Ln', 'Portland', 'OR', '97201', 'USA', '555-1008', NULL, 'Non-Profit');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `commission_pct` decimal(3,2) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `job_title` varchar(50) DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `first_name`, `last_name`, `email`, `phone_number`, `hire_date`, `salary`, `commission_pct`, `department`, `job_title`, `manager_id`, `is_active`, `created_at`) VALUES
(1, 'John', 'Smith', 'john.smith@company.com', '555-0101', '2020-01-15', 75000.00, 0.10, 'IT', 'Developer', 2, 1, '2026-02-15 12:12:23'),
(2, 'Jane', 'Doe', 'jane.doe@company.com', '555-0102', '2019-03-20', 85000.00, 0.15, 'IT', 'Team Lead', NULL, 1, '2026-02-15 12:12:23'),
(3, 'Robert', 'Johnson', 'robert.j@company.com', '555-0103', '2021-06-10', 65000.00, 0.05, 'Sales', 'Sales Rep', 4, 1, '2026-02-15 12:12:23'),
(4, 'Maria', 'Garcia', 'maria.g@company.com', '555-0104', '2018-11-05', 95000.00, 0.20, 'Sales', 'Sales Manager', NULL, 1, '2026-02-15 12:12:23'),
(5, 'Michael', 'Brown', 'michael.b@company.com', '555-0105', '2022-02-28', 55000.00, NULL, 'Marketing', 'Marketing Specialist', 6, 1, '2026-02-15 12:12:23'),
(6, 'Sarah', 'Wilson', 'sarah.w@company.com', '555-0106', '2019-08-12', 78000.00, NULL, 'Marketing', 'Marketing Manager', NULL, 1, '2026-02-15 12:12:23'),
(7, 'David', 'Lee', 'david.lee@company.com', '555-0107', '2020-09-30', 72000.00, 0.08, 'IT', 'Developer', 2, 1, '2026-02-15 12:12:23'),
(8, 'Lisa', 'Anderson', 'lisa.a@company.com', '555-0108', '2021-12-01', 58000.00, NULL, 'HR', 'HR Specialist', 9, 1, '2026-02-15 12:12:23'),
(9, 'James', 'Taylor', 'james.t@company.com', '555-0109', '2017-04-18', 89000.00, NULL, 'HR', 'HR Manager', NULL, 1, '2026-02-15 12:12:23'),
(10, 'Emily', 'Martinez', 'emily.m@company.com', '555-0110', '2022-07-22', 62000.00, 0.12, 'Sales', 'Sales Rep', 4, 1, '2026-02-15 12:12:23');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `required_date` date DEFAULT NULL,
  `shipped_date` date DEFAULT NULL,
  `ship_via` varchar(50) DEFAULT NULL,
  `freight` decimal(10,2) DEFAULT NULL,
  `ship_name` varchar(100) DEFAULT NULL,
  `ship_address` text DEFAULT NULL,
  `ship_city` varchar(50) DEFAULT NULL,
  `ship_country` varchar(50) DEFAULT NULL,
  `order_status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `employee_id`, `order_date`, `required_date`, `shipped_date`, `ship_via`, `freight`, `ship_name`, `ship_address`, `ship_city`, `ship_country`, `order_status`) VALUES
(1, 1, 3, '2024-01-10', '2024-01-20', '2024-01-15', 'UPS', 25.00, 'Tech Solutions Inc', '123 Main St', 'San Francisco', 'USA', 'Shipped'),
(2, 1, 3, '2024-02-05', '2024-02-15', '2024-02-10', 'FedEx', 35.50, 'Tech Solutions Inc', '123 Main St', 'San Francisco', 'USA', 'Shipped'),
(3, 2, 3, '2024-01-15', '2024-01-25', '2024-01-18', 'UPS', 42.00, 'Global Enterprises', '456 Oak Ave', 'New York', 'USA', 'Shipped'),
(4, 3, 5, '2024-02-10', '2024-02-20', NULL, 'USPS', 12.75, 'Startup Hub', '789 Market St', 'Austin', 'USA', 'Processing'),
(5, 4, 5, '2024-02-12', '2024-02-22', '2024-02-15', 'UPS', 38.25, 'Retail World', '321 Pine Rd', 'Chicago', 'USA', 'Shipped'),
(6, 5, 8, '2024-02-15', '2024-02-25', NULL, 'FedEx', 52.00, 'Education Plus', '654 College Blvd', 'Boston', 'USA', 'Processing'),
(7, 2, 3, '2024-02-18', '2024-02-28', '2024-02-20', 'UPS', 28.90, 'Global Enterprises', '456 Oak Ave', 'New York', 'USA', 'Shipped'),
(8, 6, 5, '2024-02-20', '2024-03-01', NULL, 'USPS', 15.50, 'Healthcare Systems', '987 Medical Dr', 'Los Angeles', 'USA', 'Pending'),
(9, 7, 8, '2024-02-22', '2024-03-02', '2024-02-25', 'FedEx', 45.00, 'Government Agency', '147 Federal Pl', 'Washington', 'USA', 'Shipped'),
(10, 8, 8, '2024-02-25', '2024-03-05', NULL, 'UPS', 22.30, 'Non-Profit Org', '258 Charity Ln', 'Portland', 'USA', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `discount` decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_detail_id`, `order_id`, `product_id`, `unit_price`, `quantity`, `discount`) VALUES
(1, 1, 1, 1299.99, 2, 0.00),
(2, 1, 2, 29.99, 5, 0.05),
(3, 1, 4, 349.99, 1, 0.00),
(4, 2, 3, 49.99, 10, 0.10),
(5, 2, 5, 89.99, 3, 0.00),
(6, 3, 1, 1299.99, 1, 0.00),
(7, 3, 6, 159.99, 2, 0.00),
(8, 4, 2, 29.99, 20, 0.15),
(9, 4, 7, 79.99, 8, 0.05),
(10, 5, 8, 69.99, 5, 0.00),
(11, 5, 9, 199.99, 2, 0.00),
(12, 6, 4, 349.99, 3, 0.10),
(13, 6, 10, 299.99, 2, 0.05),
(14, 7, 5, 89.99, 4, 0.00),
(15, 7, 2, 29.99, 15, 0.10),
(16, 8, 1, 1299.99, 1, 0.00),
(17, 8, 6, 159.99, 3, 0.00),
(18, 9, 3, 49.99, 12, 0.05),
(19, 9, 7, 79.99, 10, 0.10),
(20, 10, 9, 199.99, 3, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity_in_stock` int(11) DEFAULT NULL,
  `reorder_level` int(11) DEFAULT NULL,
  `discontinued` tinyint(1) DEFAULT 0,
  `date_added` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `category`, `unit_price`, `quantity_in_stock`, `reorder_level`, `discontinued`, `date_added`) VALUES
(1, 'Laptop Pro', 'High-performance laptop with 16GB RAM', 'Electronics', 1299.99, 50, 10, 0, '2023-01-10'),
(2, 'Wireless Mouse', 'Ergonomic wireless mouse', 'Accessories', 29.99, 200, 25, 0, '2023-01-15'),
(3, 'USB-C Hub', '7-in-1 USB-C hub with HDMI', 'Accessories', 49.99, 150, 20, 0, '2023-02-01'),
(4, 'Monitor 27\"', '4K UHD LED Monitor', 'Electronics', 349.99, 30, 5, 0, '2023-02-10'),
(5, 'Keyboard', 'Mechanical gaming keyboard', 'Accessories', 89.99, 75, 15, 0, '2023-03-05'),
(6, 'SSD 1TB', 'NVMe M.2 SSD drive', 'Storage', 159.99, 100, 20, 0, '2023-03-12'),
(7, 'RAM 16GB', 'DDR4 RAM module', 'Components', 79.99, 120, 25, 0, '2023-04-01'),
(8, 'Webcam HD', '1080p HD webcam', 'Electronics', 69.99, 60, 10, 0, '2023-04-15'),
(9, 'Headset', 'Noise-cancelling headset', 'Audio', 199.99, 40, 8, 0, '2023-05-01'),
(10, 'Tablet', '10-inch Android tablet', 'Electronics', 299.99, 25, 5, 0, '2023-05-20');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `project_name` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `actual_cost` decimal(15,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `priority` int(11) DEFAULT NULL,
  `completion_percentage` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `project_name`, `start_date`, `end_date`, `budget`, `actual_cost`, `status`, `priority`, `completion_percentage`) VALUES
(1, 'Website Redesign', '2024-01-01', '2024-03-31', 50000.00, 35000.00, 'In Progress', 1, 70.00),
(2, 'Mobile App Development', '2024-02-01', '2024-05-30', 75000.00, 25000.00, 'In Progress', 2, 33.33),
(3, 'Database Migration', '2024-01-15', '2024-02-28', 30000.00, 28000.00, 'Completed', 1, 100.00),
(4, 'Security Audit', '2024-03-01', '2024-03-15', 15000.00, 12000.00, 'Not Started', 3, 0.00),
(5, 'Training Program', '2024-02-15', '2024-04-15', 25000.00, 10000.00, 'In Progress', 2, 40.00),
(6, 'Hardware Upgrade', '2024-01-10', '2024-02-10', 45000.00, 43000.00, 'Completed', 1, 100.00),
(7, 'Cloud Migration', '2024-03-01', '2024-06-30', 100000.00, 15000.00, 'Planning', 1, 15.00),
(8, 'AI Implementation', '2024-04-01', '2024-08-31', 200000.00, 0.00, 'Planning', 1, 0.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
