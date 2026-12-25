// LIBRARY: tools for the applet, drawing and dates
import java.applet.Applet;
import java.awt.*;
import java.time.LocalDate;

// RUNNABLE: lets the animation run
public class MessageApplet extends Applet
    implements Runnable {

  // MESSAGE: change the text here
  String message = "Welcome to our website";

  // DURATION: the message is valid for 2 months
  // CHANGE: start date (year, month, day)
  LocalDate startDate = LocalDate.of(2026, 12, 1);
  LocalDate endDate = startDate.plusMonths(2);

  // DISPLAY TIME: the animation moves for 30 seconds
  int seconds = 30;

  int x = 0;
  boolean running = false;

  // Start the animation
  public void start() {
    running = true;
    Thread timer = new Thread(this);
    timer.start();
  }

  // Stop the animation
  public void stop() {
    running = false;
  }

  // ANIMATION: moves the message to the right
  public void run() {
    int count = 0;
    while (running && count < seconds * 20) {
      x = x + 5;
      if (x > getWidth()) {
        x = 0;
      }
      repaint();
      count = count + 1;
      try {
        Thread.sleep(50); // 20 moves in 1 second
      } catch (InterruptedException e) {
        running = false;
      }
    }
  }

  // Draw the message on the screen
  public void paint(Graphics g) {
    LocalDate today = LocalDate.now();
    g.setFont(new Font("Arial", Font.BOLD, 20));

    if (today.isBefore(startDate) || today.isAfter(endDate)) {
      g.drawString("No message today", 20, 50);
    } else {
      g.drawString(message, x, 50);
    }
  }
}
