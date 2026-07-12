CREATE TABLE invoices (
    id INT PRIMARY KEY,
    user_owner VARCHAR(50),
    amount INT,
    details VARCHAR(255)
);

INSERT INTO invoices (id, user_owner, amount, details) VALUES (1, 'wiener', 100, 'اشتراك إنترنت مايو');
INSERT INTO invoices (id, user_owner, amount, details) VALUES (2, 'carlos', 5000, 'مكافأة سرية من الإدارة');
