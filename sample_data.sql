-- Optional fictional data: import once into a new, empty database.
USE neighbournest_db;

INSERT INTO members (name, status) VALUES
('Sample Member A', 'Pending'),
('Sample Member B', 'Pending'),
('Sample Member C', 'Approved');

INSERT INTO reports (title, status) VALUES
('Sample flagged post', 'Pending review'),
('Sample reviewed post', 'Reviewed');

INSERT INTO issues (title, status) VALUES
('Street light repair', 'Open'),
('Road maintenance', 'In progress'),
('Water supply issue', 'Resolved');

INSERT INTO `events` (title, status) VALUES
('Community meeting', 'Published'),
('Neighbourhood clean-up', 'Published'),
('Future community activity', 'Draft');

INSERT INTO services (title, status) VALUES
('Community library', 'Active'),
('Local gardening service', 'Active'),
('Repair service', 'Inactive');
