import java.applet.Applet;
import java.awt.*;
import java.time.LocalDate;

public class GameZoneApplet extends Applet implements Runnable {
    int textX = 20, step = 3;
    // basePrice = السعر الأصلي قبل الخصم | finalPrice = السعر بعد الخصم (يحسب تلقائي من basePrice)
    // عشان تغيّرين نسبة الخصم: غيّري الرقم 0.65 (هنا الخصم 35%)، مثلاً 0.50 يعني خصم 50%
    double basePrice = 119.0, finalPrice = basePrice * 0.65;
    // Set the promotional period
    // تحديد فترة العرض: يبدأ 2026-12-26 وتقدرين تغيّرين عدد الأشهر من plusMonths(2)
    LocalDate offerEnd = LocalDate.of(2026, 12, 26).plusMonths(2);
    // نص البانر اللي يطلع فوق - تقدرين تغيّرين الجملة هنا
    String bannerText = "FLASH SALE: 35% OFF - Valid for 2 Months";

    public void init() {
        // لون خلفية الابلت (الشاشة كلها): هنا درجة أزرق فاتحة (ثيم Blue) - غيّري الأرقام الثلاثة R,G,B هنا
        setBackground(new Color(238, 241, 250));
        if (LocalDate.now().isAfter(offerEnd)) bannerText = "Offer Expired";
        new Thread(this).start();
    }

    public void run() {
        // Animate the message during the promotional period
        while (true) {
            textX += step;
            if (textX > getWidth() - 250 || textX < 15) step = -step;
            repaint();
            try { Thread.sleep(60); } catch (InterruptedException e) { return; }
        }
    }

    public void paint(Graphics g) {
        // Display the message within the promotion dates
        // لون إطار المربع (الحدود حول الابلت): Dark Slate Blue - غيّري الأرقام هنا لتغيير لون الإطار
        g.setColor(new Color(72, 61, 139));
        g.drawRect(6, 6, getWidth() - 12, getHeight() - 12);
        g.setFont(new Font("SansSerif", Font.BOLD, 14));
        // لون نص "FLASH SALE" (البانر المتحرك): Midnight Blue
        g.setColor(new Color(25, 25, 112));
        g.drawString(bannerText, textX, 48);
        // لون نص السعر الأصلي (Original Price)
        g.setColor(new Color(51, 51, 51));
        g.drawString("Original Price: " + basePrice + " SAR", 25, 96);
        // لون نص السعر بعد الخصم (Discounted Price): Dark Slate Blue - هذا السطر يطبع السعر النهائي اللي يتحسب فوق من finalPrice
        g.setColor(new Color(72, 61, 139));
        g.drawString(String.format("Discounted Price: %.2f SAR", finalPrice), 25, 138);
    }
}
