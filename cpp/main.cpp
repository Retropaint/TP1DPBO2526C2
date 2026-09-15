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

  Film(string judul, string genre, int durasi, double hargaTiket) {
    this->judul = judul;
    this->genre = genre;
    this->durasi = durasi;
    this->hargaTiket = hargaTiket;
  }
};
