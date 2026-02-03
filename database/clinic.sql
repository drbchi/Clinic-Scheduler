-- Create Database
CREATE DATABASE clinic_scheduler;
USE clinic_scheduler;

-- Patients Table
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    date_of_birth DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Doctors Table
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    working_start TIME DEFAULT '09:00:00',
    working_end TIME DEFAULT '17:00:00',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments Table
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration INT DEFAULT 30,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO patients (name, email, phone, address, date_of_birth) VALUES
('Milan Koirala', 'milan.k@example.com', '9841010011', 'Kathmandu, Balkumari', '1990-03-12'),
('Rojina Bista', 'rojina.b@example.com', '9841010012', 'Lalitpur, Jawalakhel', '1992-07-05'),
('Saugat Moktan', 'saugat.m@example.com', '9841010013', 'Bhaktapur, Dekochaur', '1987-11-18'),
('Asmita Basnet', 'asmita.b@example.com', '9841010014', 'Pokhara, Bagar', '1993-05-22'),
('Ujjwal Manandhar', 'ujjwal.m@example.com', '9841010015', 'Chitwan, Khairahani', '1988-12-30'),
('Prakriti Khatri', 'prakriti.k@example.com', '9841010016', 'Dhankuta, Hile', '1991-08-14'),
('Siddhant Tamang', 'siddhant.t@example.com', '9841010017', 'Ilam, Fikkal', '1985-01-19'),
('Rojina Shahi', 'rojina.s@example.com', '9841010018', 'Biratnagar, Rani Bazaar', '1994-06-07'),
('Kamal KC', 'kamal.kc@example.com', '9841010019', 'Siraha, Lahan', '1989-09-25'),
('Anupama Rayamajhi', 'anupama.r@example.com', '9841010020', 'Solukhumbu, Namche', '1995-02-11');

INSERT INTO doctors (name, specialty, email, phone, working_start, working_end) VALUES
('Dr. Prakash Shrestha', 'General Medicine', 'prakash.s@clinic.com', '9842000201', '09:00:00', '17:00:00'),
('Dr. Mina Thapa', 'Cardiology', 'mina.t@clinic.com', '9842000202', '10:00:00', '18:00:00'),
('Dr. Sanjay Gurung', 'Pediatrics', 'sanjay.g@clinic.com', '9842000203', '08:00:00', '16:00:00'),
('Dr. Kavita Bhatt', 'Gynecology', 'kavita.b@clinic.com', '9842000204', '09:30:00', '17:30:00'),
('Dr. Arjun Karki', 'Dermatology', 'arjun.k@clinic.com', '9842000205', '10:00:00', '18:00:00'),
('Dr. Smita Rai', 'Ophthalmology', 'smita.r@clinic.com', '9842000206', '08:30:00', '16:30:00'),
('Dr. Ramesh Shrestha', 'Endocrinology', 'ramesh.s@clinic.com', '9842000207', '09:00:00', '17:00:00'),
('Dr. Anjali Adhikari', 'Nephrology', 'anjali.a@clinic.com', '9842000208', '10:00:00', '18:00:00'),
('Dr. Deepak Thapa', 'Orthopedics', 'deepak.t@clinic.com', '9842000209', '09:00:00', '17:00:00'),
('Dr. Sapna Shrestha', 'Surgery', 'sapna.s@clinic.com', '9842000210', '08:30:00', '16:30:00');


INSERT INTO users (name, email, password) VALUES (
    'Admin',
    'admin@clinic.com',
    '$2y$10$ilLoRIwEClbAX6hIdCP35.okC5L0jPH8HuvM4G.Yh8AW0f/T3lTre'
);