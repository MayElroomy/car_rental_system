CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(225) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL
);


CREATE TABLE `car` (
  `plate_number` int(11) NOT NULL,
  `brand` varchar(20) NOT NULL,
  `type` varchar(20) NOT NULL,
  `model` varchar(20) NOT NULL,
  `year` int(11) NOT NULL,
  `transmission` char(1) NOT NULL,
  `color` varchar(20) NOT NULL,
  `price` int(11) NOT NULL,
  `seats` int(11) NOT NULL,
  `state` char(1) NOT NULL,
  `insurance` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `office_id` int(11) DEFAULT NULL
);

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `SSN` char(14) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `phone` char(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(225) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `sex` char(1) NOT NULL,
  `birth_date` date NOT NULL,
  `address` varchar(100) NOT NULL
);


CREATE TABLE `office` (
  `office_id` int(11) NOT NULL,
  `city` varchar(20) NOT NULL,
  `location` varchar(20) NOT NULL
);

CREATE TABLE `reservation` (
  `reservation_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `plate_number` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_cost` int(11) NOT NULL,
  `reserv_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `cash_date` date DEFAULT NULL
);

CREATE TABLE `service` (
  `plate_number` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
);


ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

ALTER TABLE `car`
  ADD PRIMARY KEY (`plate_number`),

ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

ALTER TABLE `office`
  ADD PRIMARY KEY (`office_id`);

ALTER TABLE `reservation`
  ADD PRIMARY KEY (`reservation_id`),

ALTER TABLE `service`
  ADD PRIMARY KEY (`plate_number`,`start_date`,`end_date`);


ALTER TABLE `car`
  ADD FOREIGN KEY (`office_id`) REFERENCES `office` (`office_id`),


ALTER TABLE `reservation`
  ADD FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`),
  ADD FOREIGN KEY (`plate_number`) REFERENCES `car` (`plate_number`);
