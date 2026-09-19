# TP1

## Code Architecture

A single class, `Film`, contains the following 4 fields:

- `judul` (title)
- `genre`
- `durasi` (duration, in seconds)
- `hargaTiket` (Price per ticket)

All programs have the following commands:

- `add`
- `del`
- `show` (not in PHP, since films are always shown)
- `info` (not in PHP, since films are always shown)

All CLIs run on an infinite while-loop that scans for user input. Upon entering
the `exit` command, the while loop is broken and the program is stopped.

## PHP

The PHP form stores data in `data.json`. The `films` array is encoded into the
file as JSON, and decoded when reading the file.

Any actions on the page (adding, deleting, finding, etc) will refresh the page
with a `POST` method. This method contains an `actionType` attribute, similarly
to the above commands (`add`, `del`, etc).
