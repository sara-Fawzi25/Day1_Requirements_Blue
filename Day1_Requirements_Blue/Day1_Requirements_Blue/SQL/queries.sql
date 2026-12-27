-- امثلة استعلامات (للمراجعة فقط، مو لازم تشغلينها)

-- عرض كل الطلبات، الاحدث اول
SELECT * FROM Orders ORDER BY CreatedAt DESC;

-- عرض كل الاستفسارات
SELECT * FROM Enquiries ORDER BY CreatedAt DESC;

-- مجموع المبيعات لكل لعبة
SELECT GameTitle, SUM(TotalPrice) AS TotalSales
FROM Orders
GROUP BY GameTitle;
