CREATE DATABASE IF NOT EXISTS civil_registry_db;
USE civil_registry_db;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS certificate_requests;
DROP TABLE IF EXISTS civil_records;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(60) DEFAULT 'Administrator',
    status VARCHAR(30) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE civil_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_type ENUM('Birth','Marriage','Death') NOT NULL,
    registry_no VARCHAR(80) NOT NULL UNIQUE,
    person_name VARCHAR(180) NOT NULL,
    event_date DATE NOT NULL,
    event_place VARCHAR(180) NOT NULL,
    sex VARCHAR(20) NULL,
    father_name VARCHAR(180) NULL,
    mother_name VARCHAR(180) NULL,
    spouse_name VARCHAR(180) NULL,
    cause_of_death VARCHAR(255) NULL,
    remarks TEXT NULL,
    status VARCHAR(60) DEFAULT 'Registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE certificate_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference_no VARCHAR(80) NOT NULL UNIQUE,
    requester_name VARCHAR(180) NOT NULL,
    certificate_type ENUM('Birth','Marriage','Death','Certification') NOT NULL,
    registry_no VARCHAR(80) NOT NULL,
    purpose VARCHAR(255) NULL,
    status VARCHAR(80) DEFAULT 'Pending',
    request_date DATE NOT NULL,
    release_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    or_no VARCHAR(80) NOT NULL UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    cashier VARCHAR(120) NOT NULL,
    payment_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES certificate_requests(id) ON DELETE CASCADE
);

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity VARCHAR(255) NOT NULL,
    icon VARCHAR(40) DEFAULT 'bi-check-circle',
    color VARCHAR(40) DEFAULT 'text-primary',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (fullname, username, password, role) VALUES
('System Administrator', 'admin', MD5('admin123'), 'Administrator'),
('Civil Registrar', 'registrar', MD5('registrar123'), 'Civil Registrar');

INSERT INTO civil_records (record_type, registry_no, person_name, event_date, event_place, sex, father_name, mother_name, spouse_name, cause_of_death, remarks, status) VALUES
('Birth','BR-2025-00521','Juan Miguel D. Santos','2025-05-25','Municipal Health Office','Male','Miguel Santos','Ana Dela Cruz',NULL,NULL,'Live birth registration','Registered'),
('Birth','BR-2025-00522','Liam Nathaniel F. Garcia','2025-05-24','District Hospital','Male','Rafael Garcia','Mariel Flores',NULL,NULL,'On-time registration','Registered'),
('Birth','BR-2025-00523','Sofia Marie P. Lopez','2025-04-19','Rural Health Unit','Female','Noel Lopez','Camille Perez',NULL,NULL,'Verified record','Registered'),
('Marriage','MR-2025-00231','Pedro Cruz','2025-05-25','Municipal Hall',NULL,NULL,NULL,'Maria Reyes',NULL,'Marriage record updated','Registered'),
('Marriage','MR-2025-00232','Carlos Mendoza','2025-03-12','Parish Church',NULL,NULL,NULL,'Angela Ramos',NULL,'For certificate request','Registered'),
('Death','DR-2025-00102','Rosa G. Dela Cruz','2025-05-24','District Hospital','Female',NULL,NULL,NULL,'Cardiac arrest','Death record registered','Registered'),
('Death','DR-2025-00103','Ramon T. Reyes','2025-02-16','Barangay Health Station','Male',NULL,NULL,NULL,'Natural causes','Verified death registration','Registered');

INSERT INTO certificate_requests (reference_no, requester_name, certificate_type, registry_no, purpose, status, request_date, release_date) VALUES
('CR-2025-00460','Juan Miguel D. Santos','Birth','BR-2025-00521','School Enrollment','Pending','2025-05-25',NULL),
('CR-2025-00459','Pedro Cruz & Maria Reyes','Marriage','MR-2025-00231','Legal Requirement','Under Verification','2025-05-25',NULL),
('CR-2025-00458','Rosa G. Dela Cruz','Death','DR-2025-00102','Insurance Claim','Approved','2025-05-24',NULL),
('CR-2025-00457','Ana Marie P. Lopez','Certification','BR-2025-00523','Employment','For Payment','2025-05-24',NULL),
('CR-2025-00456','Liam Nathaniel F. Garcia','Birth','BR-2025-00522','Passport Application','For Printing','2025-05-24',NULL);

INSERT INTO payments (request_id, or_no, amount, cashier, payment_date) VALUES
(3,'OR-2025-00589',150.00,'System Administrator','2025-05-25');

INSERT INTO activity_logs (activity, icon, color, created_at) VALUES
('New birth record registered - BR-2025-00521','bi-person-hearts','text-primary',NOW()),
('Marriage record updated - MR-2025-00231','bi-heart-fill','text-danger',NOW()),
('Death record registered - DR-2025-00102','bi-cross','text-primary',NOW()),
('Certificate request approved - CR-2025-00458','bi-check-circle-fill','text-success',NOW()),
('Payment received - OR-2025-00589','bi-cash-coin','text-success',NOW());
