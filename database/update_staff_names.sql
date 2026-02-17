-- Update staff names to Malaysian names
-- This script updates the existing staff records with new Malaysian names and emails

-- First, update ALL employee pictures to user.jpg
UPDATE tblemployees
SET image_path = '../uploads/images/user.jpg';

-- Update emp_id 1: Change Nathaniel Nkrumah to Naim Danial (keep email as admin@gmail.com)
UPDATE tblemployees
SET
    first_name = 'Naim',
    last_name = 'Danial',
    middle_name = '',
    image_path = '../uploads/images/user.jpg'
WHERE emp_id = 1;

-- Update emp_id 2: Change Micheal Nkrumah to Mikeal Hafiz
UPDATE tblemployees
SET
    first_name = 'Mikeal',
    last_name = 'Hafiz',
    middle_name = '',
    email_id = 'mike@gmail.com',
    image_path = '../uploads/images/user.jpg'
WHERE emp_id = 2;

-- Update emp_id 3: Change Bridget Gafa to Burhan Gafa
UPDATE tblemployees
SET
    first_name = 'Burhan',
    last_name = 'Gafa',
    middle_name = '',
    email_id = 'bridget@gmail.com',
    image_path = '../uploads/images/user.jpg'
WHERE emp_id = 3;

-- Add Nur Itmiknan Husna as a new staff member
INSERT INTO tblemployees (department, first_name, last_name, middle_name, phone_number, designation, email_id, password, gender, image_path, role, staff_id, is_supervisor, password_reset, lock_unlock, date_created, supervisor_id, can_be_assigned)
VALUES (1, 'Nur Itmiknan', 'Husna', '', '0000000003', 'Mobile App Developer', 'itmiknanhusna@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Female', '../uploads/images/user.jpg', 'Staff', 'LLM 004', 0, 1, 0, NOW(), 3, 'YES');

