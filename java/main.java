import java.util.ArrayList;
import java.util.Scanner;

public class Main {
  static void printHelp() {
    System.out.println("add [title] [genre] [duration] [ticketPrice]");
    System.out.println("del [title]");
    System.out.println("info [title]");
    System.out.println("show");
    System.out.println("help");
    System.out.println("exit");
    System.out.println();
  }

  public static void main(String[] args) {
    ArrayList<Film> films = new ArrayList<Film>();
    printHelp();

    while (true) {
      Scanner input = new Scanner(System.in);
      String action = input.next();
      if (action.contains("add")) {
        Film newFilm = new Film(input.next().trim(), input.next().trim(), input.nextInt(), input.nextDouble());
        films.add(newFilm);
        System.out.println("Added!");
        System.out.println(newFilm.judul);
      } else if (action.contains("show")) {
        if (films.size() == 0) {
          System.out.println("No films!");
        } else {
          System.out.println("Films:");
          for (int i = 0; i < films.size(); i++) {
            Film film = films.get(i);
            System.out.println(film.judul + " " + film.genre + " " + film.durasi + " " + film.hargaTiket);
          }
        }
      } else if (action.contains("del")) {
        String toFind = input.next().trim();
        boolean removed = false;
        for (int i = 0; i < films.size(); i++) {
          if (films.get(i).judul.equals(toFind)) {
            films.remove(i);
            removed = true;
            System.out.println("Removed!");
            break;
          }
        }
        if (!removed) {
          System.out.println("Nothing to remove!");
        }
      } else if (action.equals("info")) {
        String toFind = input.next().trim();
        for (int i = 0; i < films.size(); i++) {
          Film film = films.get(i);
          if (film.judul.equals(toFind)) {
            System.out.println(film.judul + " " + film.genre + " " + film.durasi + " " + film.hargaTiket);
            break;
          }
        }
      } else if (action.equals("help")) {
        printHelp();
      } else if (action.equals("exit")) {
        System.out.println("bye!");
        break;
      }
    }
  }
}
