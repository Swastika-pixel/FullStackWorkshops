-- Week 3 Workshop

CREATE TABLE Levels (
  LevelID INT PRIMARY KEY,
  LevelName VARCHAR(50)
);

CREATE TABLE Courses (
  CourseID INT PRIMARY KEY,
  Title VARCHAR(100),
  Description VARCHAR(255),
  Image VARCHAR(500),
  Alt VARCHAR(255),
  LevelID INT,
  LengthWeeks INT,
  FOREIGN KEY (LevelID) REFERENCES Levels(LevelID)
);

CREATE TABLE Resources (
  ResourceID INT PRIMARY KEY,
  CourseID INT,
  Title VARCHAR(100),
  URL VARCHAR(255),
  FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
);

INSERT INTO Levels (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

INSERT INTO Courses (CourseID, Title, Description, Image, Alt, LevelID, LengthWeeks) VALUES
(1, 'Full Stack Development', 'Full Stack Development is the basic introductory course to php, mysql and security.', 'https://media.istockphoto.com/id/1363276509/photo/teacher-giving-computer-science-lecture-to-diverse-multiethnic-group-of-female-and-male.jpg?s=1024x1024&w=is&k=20&c=H5Dhh4QacrUmdxW7ncdWsB-1Xh1FOx8ivshDh7Y3sJc=', 'Teacher giving lecture about computer science.', 1, 12),
(2, 'Concept Of Ai', 'Concept of AI is the basic introductory machine learning code built on mathematics concepts and python programming.', 'https://www.openaccessgovernment.org/wp-content/uploads/2025/06/iStock-2164746643-1068x610.jpg', 'A diagram of AI concept', 1, 10),
(3, 'Object Oriented Design and Programming', 'Designing modular, scalable, and maintainable software by modeling real-world entities through objects, classes, and core design principles.', 'https://cdn-proxy.slickplan.com/wp-content/uploads/2025/08/class-diagram-dependency-relationship.jpg', 'A class diagram with boxes and arrows', 2, 12),
(4, 'Internet Software Architecture', 'Designing scalable, reliable, and distributed web systems using modern protocols, APIs, and cloud-native architecture patterns.', 'https://media.istockphoto.com/id/2149328154/vector/lan-network-3d-diagram.jpg?s=612x612&w=0&k=20&c=0sWs7plVl8iAwxR1eNJVwWEROHpmzkNcM3BuGg4nQOg=', 'A network of connected servers', 2, 8),
(5, 'Computational Mathematics', 'Solving complex continuous mathematical problems through numerical algorithms, scientific computing, and error-controlled simulations.', 'https://cdn.graphpad.com/faq/210/images/210aaa.png', 'A graph plotted on datas', 3, 12);

INSERT INTO Resources (ResourceID, CourseID, Title, URL) VALUES
(1, 1, 'MDN website', 'https://developer.mozilla.org/en-US/docs/Web/HTML'),
(2, 1, 'W3Schools HTML Tutorial', 'https://www.w3schools.com/html/default.asp'),
(3, 1, 'PHP Manual', 'https://www.php.net/manual/en/'),
(4, 2, 'Python Documentation', 'https://docs.python.org/3/'),
(5, 3, 'Java Tutorials', 'https://docs.oracle.com/javase/tutorial/'),
(6, 5, 'NumPy Documentation', 'https://numpy.org/doc/stable/');

SELECT r.Title, c.Title AS CourseName
FROM Resources r
INNER JOIN Courses c ON r.CourseID = c.CourseID;

SELECT c.Title AS CourseName, r.Title
FROM Courses c
LEFT JOIN Resources r ON c.CourseID = r.CourseID;

CREATE VIEW vw_CourseResources AS
SELECT c.Title AS CourseName, l.LevelName, r.Title AS ResourceTitle, r.URL
FROM Courses c
INNER JOIN Levels l ON c.LevelID = l.LevelID
INNER JOIN Resources r ON c.CourseID = r.CourseID;

SELECT *
FROM vw_CourseResources
WHERE LevelName = 'Beginner';

SELECT CourseID, COUNT(*) AS ResourceCount
FROM Resources
GROUP BY CourseID;

WITH ResourceCounts AS (
  SELECT CourseID, COUNT(*) AS ResourceCount
  FROM Resources
  GROUP BY CourseID
)
SELECT *
FROM ResourceCounts
WHERE ResourceCount >= 2;