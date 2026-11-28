-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: hotel_booking_system
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `booking_id` int NOT NULL,
  `guest_id` int DEFAULT NULL,
  `room_id` int DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `check_in_date` date DEFAULT NULL,
  `check_out_date` date DEFAULT NULL,
  `booking_status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`booking_id`),
  KEY `fk_guest_id` (`guest_id`),
  KEY `fk_room_id` (`room_id`),
  CONSTRAINT `fk_guest_id` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`guest_id`),
  CONSTRAINT `fk_room_id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,1,1,'2026-08-20','2026-09-01','2026-09-03','Completed'),(2,2,2,'2026-08-25','2026-09-05','2026-09-08','Completed'),(3,3,3,'2026-09-20','2026-10-04','2026-10-07','Checked-in'),(4,4,4,'2026-09-25','2026-10-05','2026-10-08','Checked-in'),(5,5,5,'2026-09-28','2026-10-10','2026-10-12','Confirmed'),(6,6,6,'2026-09-30','2026-10-15','2026-10-18','Confirmed'),(7,7,7,'2026-10-01','2026-10-20','2026-10-23','Confirmed'),(8,8,8,'2026-10-02','2026-10-25','2026-10-27','Cancelled'),(9,1,2,'2026-10-03','2026-11-01','2026-11-04','Confirmed'),(10,2,5,'2026-10-04','2026-11-10','2026-11-13','Confirmed'),(11,3,6,'2026-10-04','2026-11-15','2026-11-17','Confirmed'),(12,4,8,'2026-10-05','2026-11-20','2026-11-24','Confirmed');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `check_ins`
--

DROP TABLE IF EXISTS `check_ins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `check_ins` (
  `check_in_id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `staff_id` int DEFAULT NULL,
  `check_in_date_time` datetime DEFAULT NULL,
  PRIMARY KEY (`check_in_id`),
  KEY `fk_booking_id` (`booking_id`),
  KEY `fk_staff_id` (`staff_id`),
  CONSTRAINT `fk_staff_id` FOREIGN KEY (`staff_id`) REFERENCES `staffs` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `check_ins`
--

LOCK TABLES `check_ins` WRITE;
/*!40000 ALTER TABLE `check_ins` DISABLE KEYS */;
INSERT INTO `check_ins` VALUES (1,1,2,'2026-09-01 14:10:00'),(2,2,3,'2026-09-05 13:45:00'),(3,3,4,'2026-10-04 15:20:00'),(4,4,5,'2026-10-05 08:15:00');
/*!40000 ALTER TABLE `check_ins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `check_outs`
--

DROP TABLE IF EXISTS `check_outs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `check_outs` (
  `check_out_id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `staff_id` int DEFAULT NULL,
  `check_out_date_time` datetime DEFAULT NULL,
  PRIMARY KEY (`check_out_id`),
  KEY `fk_booking_id_out` (`booking_id`),
  KEY `fk_staff_id_out` (`staff_id`),
  CONSTRAINT `fk_booking_id_out` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `fk_staff_id_out` FOREIGN KEY (`staff_id`) REFERENCES `staffs` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `check_outs`
--

LOCK TABLES `check_outs` WRITE;
/*!40000 ALTER TABLE `check_outs` DISABLE KEYS */;
INSERT INTO `check_outs` VALUES (1,1,3,'2026-09-03 10:30:00'),(2,2,2,'2026-09-08 11:05:00');
/*!40000 ALTER TABLE `check_outs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guests`
--

DROP TABLE IF EXISTS `guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guests` (
  `guest_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone_number` varchar(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`guest_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guests`
--

LOCK TABLES `guests` WRITE;
/*!40000 ALTER TABLE `guests` DISABLE KEYS */;
INSERT INTO `guests` VALUES (1,'Daniel','Adeyemi','08000000001','daniel@gmail.com'),(2,'Chioma','Okafor','08000000002','chioma@gmail.com'),(3,'Samuel','Bello','08000000003','samuel@gmail.com'),(4,'Aisha','Ibrahim','08000000004','Aisha@gmail.com'),(5,'Emmanuel','Eze','08000000005','emmanuel@gmail.com'),(6,'Deborah','Williams','08000000006','deborah@gmail.com'),(7,'Michael','Adebayo','08000000007','michael@gmail.com'),(8,'Esther','Nwosu','08000000008','esther@gmail.com'),(9,'Victor','Johnson','08000000009','victor@gmail.com');
/*!40000 ALTER TABLE `guests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `payment_id` int DEFAULT NULL,
  `booking_id` int DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  KEY `fk_booking_id_payment` (`booking_id`),
  CONSTRAINT `fk_booking_id_payment` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,90000,'2026-08-20','Card','Completed'),(2,2,135000,'2026-08-25','Bank Transfer','Completed'),(3,3,100000,'2026-09-20','Card','Completed'),(4,3,95000,'2026-10-04','Bank Transfer','Completed'),(5,4,100000,'2026-09-25','Card','Completed'),(6,4,110000,'2026-10-05','Bank Transfer','Completed'),(7,5,85000,'2026-09-28','Bank Transfer','Completed'),(8,6,90000,'2026-09-30','Card','Completed'),(9,7,120000,'2026-10-01','Card','Completed'),(10,9,45000,'2026-10-03','Bank Transfer','Pending'),(11,10,85000,'2026-10-04','Card','Completed'),(12,11,90000,'2026-10-04','Bank Transfer','Completed');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `room_id` int NOT NULL AUTO_INCREMENT,
  `room_number` int DEFAULT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `price_per_night` int DEFAULT NULL,
  `room_status` varchar(50) DEFAULT NULL,
  `capacity` int DEFAULT NULL,
  PRIMARY KEY (`room_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (1,101,'Standard',45000,'Avaiable',2),(2,102,'Standard',45000,'Avaiable',2),(3,201,'Deluxe',65000,'Occupied',2),(4,202,'Deluxe',70000,'Occupied',3),(5,301,'Executive',85000,'Reserved',2),(6,302,'Executive',90000,'Available',2),(7,401,'Suite',120000,'Reserved',4),(8,402,'Suite',130000,'Available',4),(9,501,'Deluxe',75000,'Available',2);
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staffs`
--

DROP TABLE IF EXISTS `staffs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staffs` (
  `staff_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone_number` varchar(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`staff_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staffs`
--

LOCK TABLES `staffs` WRITE;
/*!40000 ALTER TABLE `staffs` DISABLE KEYS */;
INSERT INTO `staffs` VALUES (1,'Obinna','Amechi','08100000001','obinna@gmail.com'),(2,'David','Offia','08100000002','david@gmail.com'),(3,'Somotochukwu','Nwanah','08100000003','nwanah@gmail.com'),(4,'Lekan','Toriola','08100000004','lekan@gmail.com'),(5,'Hameed','Lawal','08100000005','hameed@gmail.com');
/*!40000 ALTER TABLE `staffs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-26 11:51:14
