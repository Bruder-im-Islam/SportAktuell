# Design

## Gefühl
Flutlicht im Stadion: dunkel, schnell, selbstbewusst. Für Fußballer und Fans, die ihre Ausrüstung kaufen.
Der Shop soll sich anfühlen wie eine Matchday-Kampagne einer Sportmarke, nicht wie ein Baukasten-Shop.

## Richtung
Sportlich/Matchday: fast schwarzer Grund, Gold als einzige Signalfarbe, kursive kondensierte
Großbuchstaben für Headlines, harte Kanten, diagonale Schnitte (Buttons, Akzentbalken).

## Farben (Tokens in css/theme-sport.css)
| Token          | Dark      | Light     | Einsatz                                   |
|----------------|-----------|-----------|-------------------------------------------|
| --sx-bg        | #0b0b0c   | #f1f0eb   | Seitenhintergrund                         |
| --sx-surface   | #141416   | #ffffff   | Karten, Header, Footer                    |
| --sx-surface-2 | #1d1d20   | #e8e6df   | Felder, Bildflächen, Hover                |
| --sx-line      | #2b2b30   | #d6d3ca   | Rahmen, Trennlinien                       |
| --sx-text      | #f4f4f1   | #0d0d0f   | Text                                      |
| --sx-muted     | #9b9ba1   | #5c5c63   | Nebentext                                 |
| --sx-gold      | #ffc400   | #e0a400   | Akzent, sparsam: CTA, Preis, Fokus, Aktiv |
| --sx-on-gold   | #0b0b0c   | #0b0b0c   | Text auf Gold                             |

## Schriften
- Headlines, Preise, Buttons, Navigation: **Barlow Condensed** 700/800, kursiv, Großbuchstaben
- Fließtext: **Barlow** 400/500/600

## Form
- Radius: 2px, kantig
- Buttons: Parallelogramm per clip-path (8px Schräge)
- Abstände: 8er-Raster
- Schatten: keine weichen Schatten; Tiefe über Rahmen und Gold-Kante beim Hover

## Icons
Linien-Icons im Stil von lucide (Herz, Warenkorb, Nutzer, Sonne/Mond) als CSS-Masken, keine Emojis.

## No-Gos
- Keine Emojis als Icons
- Keine Verläufe als Dekoration (außer Bild-Abdunklung im Hero)
- Kein zweiter Akzentton; Rot nur für Fehler und Rabatt-Badges
