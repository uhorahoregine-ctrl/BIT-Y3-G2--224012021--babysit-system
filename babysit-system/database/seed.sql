USE babysitting_db;

-- Password for all sample accounts: password123
INSERT INTO users (username, email, password_hash, role) VALUES
('sitter_jane',  'jane@babysit.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sitter'),
('sitter_peter', 'peter@babysit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sitter'),
('parent_john',  'john@babysit.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent');

INSERT INTO babysitters (user_id, full_name, phone, hourly_rate, experience_years, is_available) VALUES
(1, 'Jane Doe',      '+250780000001', 15.00, 3, 1),
(2, 'Peter Mugisha', '+250780000003', 20.00, 2, 1);

UPDATE parents
SET full_name = 'John Smith', phone = '+250780000002', address = 'Kigali, Rwanda'
WHERE user_id = 3;

INSERT INTO bookings (sitter_id, parent_id, start_time, end_time, total, status)
SELECT bs.sitter_id, p.parent_id, '2026-12-10 09:00:00', '2026-12-10 12:00:00', 45.00, 'Confirmed'
FROM babysitters bs
CROSS JOIN parents p
WHERE bs.full_name = 'Jane Doe' AND p.user_id = 3
LIMIT 1;