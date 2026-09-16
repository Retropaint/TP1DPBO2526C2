#include <algorithm>
#include <iostream>
#include <string>
#include <vector>
using namespace std;

class Film {
public:
  string judul;
  string genre;
  int durasi;
  double hargaTiket;

  Film() {}

  Film(string judul, string genre, int durasi, double hargaTiket) {
    this->judul = judul;
    this->genre = genre;
    this->durasi = durasi;
    this->hargaTiket = hargaTiket;
  }
};

void printArguments() {
  cout << "Available commands:\n";
  cout << "add    [title] [genre] [duration (seconds)] [ticketPrice]\n";
  cout << "update [title to update] [title] [genre] [duration (seconds)] "
          "[ticketPrice]\n";
  cout << "remove [title]\n";
  cout << "show - shows all films\n";
  cout << "help - shows this list\n";
  cout << "exit - closes this program\n";
  cout << "\n";
}

int findFilm(vector<Film> films, string judul) {
  for (int f = 0; f < films.size(); f++) {
    if (films[f].judul == judul) {
      return f;
    }
  }
  return -1;
}

void printFilm(Film film) {
  cout << film.judul << " " << film.genre << " " << film.durasi << " "
       << film.hargaTiket << "\n";
}

// resets input buffer, to prevent registering excess inputs
void clearInput() { cin.ignore(numeric_limits<streamsize>::max(), '\n'); }

int main() {
  printArguments();
  vector<Film> films;

  while (true) {
    string action;
    cin >> action;

    if (action == "add") {
      Film film = Film();
      cin >> film.judul;
      if (findFilm(films, film.judul) != -1) {
        cout << "This film already exists!\n";
      } else {
        cin >> film.genre >> film.durasi >> film.hargaTiket;
        films.push_back(film);
        cout << "Added " << film.judul << "!\n";
      }
    } else if (action == "update") {
      Film film = Film();
      cin >> film.judul;
      int idx = findFilm(films, film.judul);
      if (idx == -1) {
        cout << "This film does not exist!\n";
      } else {
        cin >> film.judul >> film.genre >> film.durasi >> film.hargaTiket;
        films[idx] = film;
        cout << "Updated " << film.judul << "!\n";
      }
    } else if (action == "show") {
      if (films.size() > 0) {
        cout << "Films:" << '\n';
        for (int i = 0; i < films.size(); i++) {
          printFilm(films[i]);
        }
        cout << "\n";
      } else {
        cout << "No films!\n";
      }
    } else if (action == "remove") {
      string judul;
      cin >> judul;
      int idx = findFilm(films, judul);
      if (idx != -1) {
        films.erase(films.begin() + idx);
        cout << "Removed " << judul << "!\n";
      } else {
        cout << "This film does not exist!\n";
      }
    } else if (action == "info") {
      string judul;
      cin >> judul;
      int idx = findFilm(films, judul);
      if (idx != -1) {
        printFilm(films[idx]);
      } else {
        cout << "This film does not exist!\n";
      }
    } else if (action == "exit") {
      cout << "bye!\n";
      break;
    } else if (action == "help") {
      printArguments();
    } else {
      cout << action << " unrecognized.\n";
    }

    clearInput();
  }
}
