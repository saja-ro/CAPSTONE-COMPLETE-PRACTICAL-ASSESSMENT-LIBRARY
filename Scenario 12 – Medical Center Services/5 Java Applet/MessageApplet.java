// MessageApplet.java – animated message for Medical Center Services (Task: Java Applet)
import java.applet.Applet;   // library routine: applet base class
import java.awt.Graphics;    // library routine: drawing
import java.awt.Color;       // library routine: colours
import java.awt.Font;        // library routine: fonts

public class MessageApplet extends Applet implements Runnable {

    // The message required by the task
    private String message = "Sorry, this service time is already booked";
    private Thread animator;
    private int x = 0;
    private boolean flash = true;

    // Called once when the applet is loaded
    public void init() {
        setBackground(new Color(255, 255, 255));
        setFont(new Font("Arial", Font.BOLD, 22));
    }

    // Start the animation thread
    public void start() {
        if (animator == null) {
            animator = new Thread(this);
            animator.start();
        }
    }
    // Stop the animation thread
    public void stop() {
        animator = null;
    }

    // Move the text and switch colour every 200 ms
    public void run() {
        while (animator != null) {
            x = x + 10;
            if (x > getWidth()) {
                x = -400;
            }
            flash = !flash;
            repaint();
            try {
                Thread.sleep(200);
            } catch (InterruptedException e) {
                return;
            }
        }
    }

    // Draw the message
    public void paint(Graphics g) {
        if (flash) {
            g.setColor(new Color(198, 40, 40));
        } else {
            g.setColor(new Color(31, 58, 95));
        }
        g.drawString(message, x, 55);
    }
}
