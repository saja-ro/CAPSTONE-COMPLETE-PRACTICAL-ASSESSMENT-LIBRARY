// Library routines
import java.applet.Applet;
import java.awt.*;
import java.time.LocalDate;
import java.time.temporal.ChronoUnit;

public class MessageApplet extends Applet
    implements Runnable {

  // CHANGE: message and display duration (2 months)
  String message = "Lower fees for new students";
  LocalDate startDate = LocalDate.of(2026, 12, 1);
  LocalDate endDate = startDate.plusMonths(2);

  // CHANGE: price and discount
  double price = 200;
  double discount = 20;

  int x = 0;
  Thread timer;

  // Start the animation
  public void start() {
    timer = new Thread(this);
    timer.start();
  }

  // Stop the animation
  public void stop() {
    timer = null;
  }

  // Move the message
  public void run() {
    while (timer != null) {
      x = x + 3;
      if (x > getWidth()) {
        x = -250;
      }
      repaint();
      try {
        Thread.sleep(50);
      } catch (InterruptedException e) {
        timer = null;
      }
    }
  }

  // Draw the message and the countdown
  public void paint(Graphics g) {
    LocalDate today = LocalDate.now();
    long daysLeft = ChronoUnit.DAYS.between(today, endDate);
    g.setFont(new Font("Arial", Font.BOLD, 20));

    if (today.isBefore(startDate) || daysLeft <= 0) {
      g.drawString("No message today", 20, 40);
    } else {
      g.drawString(message, x, 40);
      g.drawString("Days left: " + daysLeft, 20, 70);
      double newPrice = price - (price * discount / 100);
      g.drawString("New price: " + newPrice, 20, 100);
    }
  }
}
