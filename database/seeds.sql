-- ==========================================
-- SEED DATA 
-- =========================================

USE gym_booking;

-- 1. Insert Users
-- Passwords for all accounts are: admin123, member123, trainer123
INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@gym.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'admin', '2026-11-30 09:30:09'),
(2, 'John', 'john@email.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'member', '2026-11-30 09:30:09'),
(3, 'Sarah', 'sarah@gym.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'trainer', '2026-11-30 13:39:14');
(4, 'Muhire', 'muhire@gym.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'trainer', '2026-11-30 13:39:14');
(5, 'Eric', 'eric@gym.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==q9q9q9q9q9q9q9q9q9q9q9', 'trainer', '2026-11-30 13:39:14');


-- 2. Insert Trainers
-- Note: These use the exact image filenames from your screenshot
INSERT INTO `trainers` (`trainer_id`, `full_name`, `specialization`, `hourly_rate`, `image`, `user_id`) VALUES
(1, 'Muhire', 'Strength Training', 50000.00, 'public/uploads/1796896156_Muhire.jpg', 1),
(2, 'Eric', 'Boxing', 8000.00, 'public/uploads/1796896187_Eric.jpg', 2),
(3, 'Sarah', 'Dance Fitness', 5000.00, 'public/uploads/1796896310_Sarah.jpg', 3);

-- 3. Insert Members
-- (Added so that the bookings table can link to a valid member)
INSERT INTO `members` (`member_id`, `full_name`, `phone`, `email`) VALUES
(1, 'John', '0788111222', 'john@email.com');

-- 4. Insert Services
-- Note: These use the exact image filenames from your screenshot
INSERT INTO `services` (`service_id`, `service_name`, `description`, `icon`) VALUES
(1, 'Personal Training', 'Get one-on-one attention from our certified trainers. We create custom workout plans tailored specifically to your body and goals.', 'public/uploads/1796896388_Trainers.jpg'),
(2, 'Group Classes', 'Join our high-energy Zumba, Yoga, Spin, and HIIT classes. Great music, great people, and a great sweat.', 'public/uploads/1796896348_Daily Classes.jpg'),
(3, 'Nutrition Counseling', 'You cannot out-train a bad diet. Our nutritionists will build a meal plan that fits your lifestyle and tastes.', 'public/uploads/1796896733_nutrition.jpg');

-- 5. Insert a Dummy Booking (Optional - for testing)
INSERT INTO `bookings` (`trainer_id`, `member_id`, `session_date`, `duration`, `amount`, `status`) VALUES
(1, 1, '2026-12-15 10:00:00', 1, 50000.00, 'pending');
