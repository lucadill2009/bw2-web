from pathlib import Path


def main():
    zielordner = Path(__file__).resolve().parent

    for nummer in range(1, 19):
        ordner = zielordner / f"Ordner_{nummer:02d}"
        ordner.mkdir(exist_ok=True)
        print(f"Erstellt oder bereits vorhanden: {ordner.name}")


if __name__ == "__main__":
    main()
