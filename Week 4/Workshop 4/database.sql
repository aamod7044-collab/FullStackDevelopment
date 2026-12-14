CREATE TABLE courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(150) NOT NULL,
    CourseDescription VARCHAR(500) NOT NULL,
    CourseImage VARCHAR(255) NULL,
    CourseLevel VARCHAR(20) NOT NULL,
    CourseWeeks INT NOT NULL
);

-- Inserted in reverse, because the newest course is shown first
INSERT INTO courses (CourseTitle, CourseDescription, CourseImage, CourseLevel, CourseWeeks) VALUES
('Programming', 'Learn programming and improve your coding skills.', 'programming.jpg', 'Intermediate', 5),
('Networking', 'Learn how computers connect and communicate.', 'network.jpg', 'Beginner', 4),
('Cyber Security', 'Learn about cyber threats and how to stay safe online.', 'cyber.jpg', 'Beginner', 6);
