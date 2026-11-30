-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 10:25 AM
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
-- Database: `osms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `BraId` varchar(20) NOT NULL,
  `BraName` varchar(100) DEFAULT NULL,
  `BraDesc` text DEFAULT NULL,
  `BraPrdList` text DEFAULT NULL,
  `IsActive` varchar(10) DEFAULT 'Active',
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `CreatedDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CatId` varchar(20) NOT NULL,
  `CatName` varchar(100) DEFAULT NULL,
  `CatDesc` text DEFAULT NULL,
  `CatParentId` varchar(20) DEFAULT NULL,
  `IsActive` varchar(10) DEFAULT 'Active',
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `CreatedDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CusId` varchar(20) NOT NULL,
  `CusName` varchar(100) DEFAULT NULL,
  `CusAdd` text DEFAULT NULL,
  `CusPhone` varchar(30) DEFAULT NULL,
  `CusEmail` varchar(100) DEFAULT NULL,
  `CusCity` varchar(50) DEFAULT NULL,
  `CusState` varchar(50) DEFAULT NULL,
  `CusJointDate` date DEFAULT NULL,
  `CusStatus` varchar(20) DEFAULT 'Active',
  `TtOrder` int(11) DEFAULT 0,
  `TtSpent` decimal(12,2) DEFAULT 0.00,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventorylog`
--

CREATE TABLE `inventorylog` (
  `LogId` varchar(20) NOT NULL,
  `PrdId` varchar(20) NOT NULL,
  `ChangeType` varchar(30) NOT NULL,
  `QtyChangeIn` int(11) DEFAULT 0,
  `QtyChangeOut` int(11) DEFAULT 0,
  `PreStock` int(11) DEFAULT 0,
  `NewStock` int(11) DEFAULT 0,
  `RefId` varchar(50) DEFAULT NULL,
  `ChangeDate` date DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `PrdId` varchar(20) NOT NULL,
  `CatId` varchar(20) DEFAULT NULL,
  `BraId` varchar(20) DEFAULT NULL,
  `PrdName` varchar(150) DEFAULT NULL,
  `PrdDesc` text DEFAULT NULL,
  `PrdSku` varchar(50) DEFAULT NULL,
  `CostPrice` decimal(12,2) DEFAULT 0.00,
  `SalePriceW` decimal(12,2) DEFAULT 0.00,
  `SalePriceR` decimal(12,2) DEFAULT 0.00,
  `PrdQty` int(11) DEFAULT 0,
  `PrdMin` int(11) DEFAULT 0,
  `PrdDime` varchar(100) DEFAULT NULL,
  `PrdWeight` varchar(50) DEFAULT NULL,
  `PrdStatus` varchar(20) DEFAULT 'Active',
  `PrdImage` varchar(255) DEFAULT NULL,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productreview`
--

CREATE TABLE `productreview` (
  `PrdRevId` varchar(20) NOT NULL,
  `PrdId` varchar(20) DEFAULT NULL,
  `CusId` varchar(20) DEFAULT NULL,
  `Rating` varchar(10) DEFAULT NULL,
  `RevText` text DEFAULT NULL,
  `RevDate` date DEFAULT NULL,
  `HelpFullCount` int(11) DEFAULT 0,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchaseord`
--

CREATE TABLE `purchaseord` (
  `PurOrdId` varchar(20) NOT NULL,
  `SupId` varchar(20) NOT NULL,
  `PurDate` date DEFAULT NULL,
  `TtAmt` decimal(12,2) DEFAULT 0.00,
  `PurStatus` varchar(20) DEFAULT 'Pending',
  `UserId` varchar(20) DEFAULT NULL,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchaseorditem`
--

CREATE TABLE `purchaseorditem` (
  `PurOrdItemId` int(11) NOT NULL,
  `PurOrdId` varchar(20) DEFAULT NULL,
  `PrdId` varchar(20) DEFAULT NULL,
  `PurQty` int(11) DEFAULT 0,
  `CostPrice` decimal(12,2) DEFAULT 0.00,
  `LineTt` decimal(12,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saleord`
--

CREATE TABLE `saleord` (
  `SaleOrdId` varchar(20) NOT NULL,
  `CusId` varchar(20) DEFAULT NULL,
  `OrdDate` date DEFAULT NULL,
  `OrdStatus` varchar(20) DEFAULT 'Pending',
  `PaymentStatus` varchar(20) DEFAULT 'Unpaid',
  `DeliveryAdd` text DEFAULT NULL,
  `DeliveryMethod` varchar(50) DEFAULT NULL,
  `BillingAdd` text DEFAULT NULL,
  `SubTt` decimal(12,2) DEFAULT 0.00,
  `TaxAmt` decimal(12,2) DEFAULT 0.00,
  `DeliveryCost` decimal(12,2) DEFAULT 0.00,
  `DiscountAmt` decimal(12,2) DEFAULT 0.00,
  `TtAmt` decimal(12,2) DEFAULT 0.00,
  `OrdNote` text DEFAULT NULL,
  `UserId` varchar(20) DEFAULT NULL,
  `DeliveryDate` date DEFAULT NULL,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saleorditem`
--

CREATE TABLE `saleorditem` (
  `SaleOrdItemId` int(11) NOT NULL,
  `SaleOrdId` varchar(20) NOT NULL,
  `PrdId` varchar(20) NOT NULL,
  `SaleQty` int(11) DEFAULT 0,
  `SalePriceR` decimal(12,2) DEFAULT 0.00,
  `OrdItemDisAmt` decimal(12,2) DEFAULT 0.00,
  `TtPrice` decimal(12,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saleordpayment`
--

CREATE TABLE `saleordpayment` (
  `SaleOrdPayId` varchar(20) NOT NULL,
  `SaleOrdID` varchar(20) NOT NULL,
  `SaleOrdPayDate` date DEFAULT NULL,
  `SaleOrdPayAmt` decimal(12,2) DEFAULT 0.00,
  `SaleOrdPayMethod` varchar(50) DEFAULT NULL,
  `SaleOrdPayTranId` varchar(100) DEFAULT NULL,
  `TranDate` date DEFAULT NULL,
  `CardLast4` varchar(4) DEFAULT NULL,
  `CardType` varchar(30) DEFAULT NULL,
  `TrnStatus` varchar(20) DEFAULT 'Pending',
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `SetId` varchar(20) NOT NULL,
  `ComName` varchar(150) DEFAULT NULL,
  `ComAdd` text DEFAULT NULL,
  `ComPhone` varchar(30) DEFAULT NULL,
  `ComEmail` varchar(100) DEFAULT NULL,
  `LeadHeadName` varchar(100) DEFAULT NULL,
  `Currency` varchar(10) DEFAULT 'MMK',
  `CreateDate` date DEFAULT NULL,
  `LogoPath` varchar(255) DEFAULT NULL,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `SupId` varchar(20) NOT NULL,
  `SupName` varchar(100) DEFAULT NULL,
  `SupAdd` text DEFAULT NULL,
  `SupPhone` varchar(30) DEFAULT NULL,
  `SupEmail` varchar(100) DEFAULT NULL,
  `SupCity` varchar(50) DEFAULT NULL,
  `SupState` varchar(50) DEFAULT NULL,
  `SupJointDate` date DEFAULT NULL,
  `SupStatus` varchar(20) DEFAULT 'Active',
  `TtPurchase` int(11) DEFAULT 0,
  `TtAmt` decimal(12,2) DEFAULT 0.00,
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserId` varchar(20) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `UserRoll` varchar(30) DEFAULT NULL,
  `IsActive` varchar(10) DEFAULT 'Active',
  `CreatedDate` datetime DEFAULT current_timestamp(),
  `ModifiedDate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserId`, `UserName`, `PasswordHash`, `FullName`, `UserRoll`, `IsActive`, `CreatedDate`, `ModifiedDate`) VALUES
('US2024000', 'admin', '$2y$10$REPLACE_THIS_WITH_PHP_PASSWORD_HASH', 'System Administrator', 'Admin', 'Active', '2026-11-29 11:41:04', '2026-11-29 11:41:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`BraId`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CatId`),
  ADD KEY `idx_cat_parent` (`CatParentId`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CusId`);

--
-- Indexes for table `inventorylog`
--
ALTER TABLE `inventorylog`
  ADD PRIMARY KEY (`LogId`),
  ADD KEY `idx_log_prd` (`PrdId`),
  ADD KEY `idx_log_ref` (`RefId`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`PrdId`),
  ADD KEY `idx_prd_cat` (`CatId`),
  ADD KEY `idx_prd_bra` (`BraId`),
  ADD KEY `idx_prd_sku` (`PrdSku`);

--
-- Indexes for table `productreview`
--
ALTER TABLE `productreview`
  ADD PRIMARY KEY (`PrdRevId`),
  ADD KEY `idx_rev_prd` (`PrdId`),
  ADD KEY `idx_rev_cus` (`CusId`);

--
-- Indexes for table `purchaseord`
--
ALTER TABLE `purchaseord`
  ADD PRIMARY KEY (`PurOrdId`),
  ADD KEY `idx_pur_sup` (`SupId`),
  ADD KEY `idx_pur_user` (`UserId`);

--
-- Indexes for table `purchaseorditem`
--
ALTER TABLE `purchaseorditem`
  ADD PRIMARY KEY (`PurOrdItemId`),
  ADD UNIQUE KEY `idx_purord_prd` (`PurOrdId`,`PrdId`),
  ADD KEY `idx_puritem_prd` (`PrdId`);

--
-- Indexes for table `saleord`
--
ALTER TABLE `saleord`
  ADD PRIMARY KEY (`SaleOrdId`),
  ADD KEY `idx_sale_cus` (`CusId`),
  ADD KEY `idx_sale_user` (`UserId`);

--
-- Indexes for table `saleorditem`
--
ALTER TABLE `saleorditem`
  ADD PRIMARY KEY (`SaleOrdItemId`),
  ADD UNIQUE KEY `idx_saleord_prd` (`SaleOrdId`,`PrdId`),
  ADD KEY `idx_saleitem_prd` (`PrdId`);

--
-- Indexes for table `saleordpayment`
--
ALTER TABLE `saleordpayment`
  ADD PRIMARY KEY (`SaleOrdPayId`),
  ADD KEY `idx_pay_ord` (`SaleOrdID`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`SetId`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`SupId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserId`),
  ADD UNIQUE KEY `uq_users_username` (`UserName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `purchaseorditem`
--
ALTER TABLE `purchaseorditem`
  MODIFY `PurOrdItemId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saleorditem`
--
ALTER TABLE `saleorditem`
  MODIFY `SaleOrdItemId` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventorylog`
--
ALTER TABLE `inventorylog`
  ADD CONSTRAINT `fk_log_prd` FOREIGN KEY (`PrdId`) REFERENCES `product` (`PrdId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_prd_bra` FOREIGN KEY (`BraId`) REFERENCES `brand` (`BraId`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prd_cat` FOREIGN KEY (`CatId`) REFERENCES `category` (`CatId`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `productreview`
--
ALTER TABLE `productreview`
  ADD CONSTRAINT `fk_rev_cus` FOREIGN KEY (`CusId`) REFERENCES `customer` (`CusId`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rev_prd` FOREIGN KEY (`PrdId`) REFERENCES `product` (`PrdId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `purchaseord`
--
ALTER TABLE `purchaseord`
  ADD CONSTRAINT `fk_pur_sup` FOREIGN KEY (`SupId`) REFERENCES `supplier` (`SupId`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pur_user` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `purchaseorditem`
--
ALTER TABLE `purchaseorditem`
  ADD CONSTRAINT `fk_puritem_ord` FOREIGN KEY (`PurOrdId`) REFERENCES `purchaseord` (`PurOrdId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_puritem_prd` FOREIGN KEY (`PrdId`) REFERENCES `product` (`PrdId`) ON UPDATE CASCADE;

--
-- Constraints for table `saleord`
--
ALTER TABLE `saleord`
  ADD CONSTRAINT `fk_sale_cus` FOREIGN KEY (`CusId`) REFERENCES `customer` (`CusId`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sale_user` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `saleorditem`
--
ALTER TABLE `saleorditem`
  ADD CONSTRAINT `fk_saleitem_ord` FOREIGN KEY (`SaleOrdId`) REFERENCES `saleord` (`SaleOrdId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_saleitem_prd` FOREIGN KEY (`PrdId`) REFERENCES `product` (`PrdId`) ON UPDATE CASCADE;

--
-- Constraints for table `saleordpayment`
--
ALTER TABLE `saleordpayment`
  ADD CONSTRAINT `fk_pay_ord` FOREIGN KEY (`SaleOrdID`) REFERENCES `saleord` (`SaleOrdId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
