# Biblioteca Digital

Projecte de PHP orientat a objectes per gestionar materials, usuaris, préstecs i reserves.

## Instal·lació i execució

```text
composer install
php -S localhost:8000
```

Obre `http://localhost:8000`.

## URLs principals

- `index.php`: dashboard.
- `?page=materials` i `?page=materials&type=dvd`: llistat i filtre de materials.
- `?page=material&id=1`: detall i auditoria d'un material.
- `?page=usuaris` i `?page=usuari&id=1`: usuaris i perfil.
- `?page=prestecs`: préstecs actius.
- `?page=prestec&material_id=2&usuari_id=1`: crear un préstec.
- `?page=retorn&material_id=1`: retornar i calcular la multa.
- `?page=reserves`: reserves actives.
- `?page=reserva&material_id=4&usuari_id=1`: crear una reserva.
- `?page=estadistiques` i `?page=auditoria`: informació del sistema.
- `?page=demo_magic`, `demo_serialization`, `demo_exceptions` i `demo_autoload`: demostracions.
- `?page=reset`: regenera la biblioteca inicial de la sessió.

## Decisions

Les reserves comparteixen el mateix comportament a `Llibre` i `DVD`, perquè només aquestes dues classes implementen `Reservable`. Des del detall d'un material disponible es pot prestar-lo o reservar-lo, i es pot provar l'excepció d'una revista. La biblioteca es guarda a la sessió i les dates antigues del generador permeten provar les multes. No s'inclou `vendor/`; Composer el genera a partir del PSR-4 de `composer.json`.

Enllaç al vídeo: https://youtu.be/7KkcpU9D75c
