class Film:
    def __init__(self, judul, genre, durasi, harga_tiket):
        self.judul = judul
        self.genre = genre
        self.durasi = durasi
        self.harga_tiket = harga_tiket


def print_help():
    print("add [title] [genre] [duration] [ticketPrice]")
    print("info [title]")
    print("show")
    print("help")
    print("exit")


films = []
while True:
    print("Enter an action (type help for a list):")
    action = input()
    if action == "add":
        film = Film("", "", 0, 0)
        film.judul = input("Title: ")
        film.genre = input("Genre: ")
        film.durasi = input("Duration (seconds): ")
        film.harga_tiket = input("Ticket price: ")
        films.append(film)
        print("Added!")
    elif action == "show":
        if len(films) == 0:
            print("No films!")
        else:
            print("Films:")
            for film in films:
                print(film.judul, film.genre, film.durasi, film.harga_tiket)
    elif action == "info":
        toFind = input("Title to find: ")
        for film in films:
            if film.judul == toFind:
                print(film.judul, film.genre, film.durasi, film.harga_tiket)
                break
    elif action == "help":
        print_help()
    elif action == "exit":
        print("bye!")
        break
    print()
