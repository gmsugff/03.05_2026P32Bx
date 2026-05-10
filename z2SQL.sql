CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    login VARCHAR(50) NOT NULL,        
    pass VARCHAR(255) NOT NULL,        
    email VARCHAR(100) NOT NULL       
);