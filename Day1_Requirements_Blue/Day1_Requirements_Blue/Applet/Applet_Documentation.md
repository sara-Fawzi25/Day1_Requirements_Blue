# Java Applet Documentation (GameZone)

This applet shows a small animated promotional banner (a flash-sale offer) for the game, and
calculates the discounted price automatically. A ready-to-use launcher, `applet.html`, is
included in this folder. To run it:
1. Compile: `javac -encoding UTF-8 GameZoneApplet.java`
2. Run: `appletviewer applet.html`

Both files were tested and verified to compile and run correctly before delivery.

See `Applet_Screenshot_Blue.png` in this folder: a real screenshot of the applet running,
showing the Original Price (119.0 SAR), the 35% discount applied automatically, and the
Discounted Price (77.35 SAR) calculated by the code.

| File / statement | Purpose |
|---|---|
| `public class GameZoneApplet` | The class name matches the file name (`GameZoneApplet.java`), as Java requires for a public class. |
| `extends Applet implements Runnable` | Makes the class a Java Applet, and lets it run its own animation thread. |
| `double basePrice = 119.0, finalPrice = basePrice * 0.65;` | The original price is fixed; the discounted price (35% off) is calculated automatically from it, not typed as a separate number. |
| `LocalDate offerEnd = LocalDate.of(2026, 12, 26).plusMonths(2);` | Defines how long the promotional offer stays valid (2 months from the start date). |
| `init()` | Runs once when the applet starts: sets the background color, checks whether the offer period has ended, and starts the animation thread. |
| `if (LocalDate.now().isAfter(offerEnd)) bannerText = "Offer Expired";` | If today's date is after the offer's end date, the banner text changes automatically to "Offer Expired". |
| `run()` | The animation loop: moves the banner text left and right (`textX += step`) and repaints the applet every 60 milliseconds. |
| `paint(Graphics g)` | Draws everything on screen: the border rectangle, the moving "FLASH SALE" banner, the Original Price, and the Discounted Price. |
| `g.drawString(String.format("Discounted Price: %.2f SAR", finalPrice), ...)` | Prints the discounted price with exactly 2 decimal places. |

Note: the only differences between the Blue and Baby versions of this applet are the
background, border and text colors (set in `init()` and `paint()`); the price logic, the
offer-end date and the animation are identical in both.
