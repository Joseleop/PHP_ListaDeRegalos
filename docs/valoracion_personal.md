# Valoración personal

Cuando abrí el enunciado pensé: "mira, un pequeño CRUD en PHP y pintar unos datos en HTML, esto está hecho". Nada más lejos de la realidad. No hay proyecto fácil, y este me lo ha recordado a cada paso.

Nada más lejos de la realidad. No hay proyecto fácil, y este me lo ha recordado a cada paso.

Vengo de Java, y lo primero que me chocó fue lo más básico. En Java, para llamar a un método de un objeto uso el punto, así que escribí con toda la tranquilidad del mundo `$conexion.set_charset(...)`. En PHP el punto no llama a nada: concatena. Me pasé un buen rato preguntándome dónde estaba el error hasta que asumí que la flecha `->` es el punto de Java, y que el punto de PHP es el `+` de los textos.

A eso se sumó el `$` delante de cada variable, que durante los primeros días me cortaba la escritura constantemente, y el `;` que en Java me sale solo y aquí se me olvidaba porque estaba demasiado ocupado pensando en todo lo demás.

También he notado de verdad la diferencia entre un lenguaje fuertemente tipado y uno débil, en un proyecto tipo CRUD, que puede ser donde más se note. En Java el compilador me avisa antes de que algo salga mal; en PHP, muchas veces, las cosas "funcionan" de una forma que no esperas. Por ejemplo, intenté añadir cada niño a una lista con `$lista += $fila` y solo conseguía uno, porque con arrays el `+` no añade, une por claves. O descubrí que si alguien mete letras en el precio, PHP no protesta: lo convierte en un cero y lo guarda tan tranquilo.

Eso me llevó a crear una clase `Validacion` y a validar tanto en el navegador como en el servidor, porque aquí nadie te protege si no lo haces tú.

Lo que más me sorprendió fue el HTML. Es lo que tengo más trabajado y pensaba que sería la parte sencilla, pero en cuanto le metes PHP dentro se convierte en una amalgama de comillas dobles dentro de simples, `echo` por todas partes y llaves sueltas que funcionan, sí, pero que hacían casi imposible leer el código. Las tablas, que nunca han sido mi fuerte, se volvieron un laberinto.

Buscando cómo hacerlo más legible descubrí la sintaxis de plantilla de PHP (`<?= ?>`, `foreach:` / `endforeach;`, `if:` / `endif;`), y fue un antes y un después: de repente el HTML volvía a parecer HTML. Por el camino también tuve mis momentos, como un `<?= include(...) ?>` que me pintaba un "1" misterioso debajo del menú.

Hace tiempo trabajé un poco con CakePHP, donde todo se divide en modelo, vista y controlador, y quise llevar esa idea a PHP nativo:

Modelo: las clases `Ninos`, `Regalos` y `Reyes`, con todo el SQL.
Controlador: cada página (`ninos.php`, `regalos.php`…).
Vista: los archivos de `vistas/`, que solo pintan.

Para no perderme, puse al principio de cada vista un glosario con las variables que recibe y de dónde vienen, porque echaba de menos ver el tipo y el origen de cada variable como en Java. Y no me salió a la primera: en una de las vistas llegué a incluir el controlador, que a su vez incluía la vista, y creé un bucle infinito precioso.

Con el aspecto visual pasó algo parecido. Mi idea inicial era usar Bootstrap, pero cuando vi cómo estaban quedando las vistas y pensé en llenarlas de `class="form-control"`, `class="btn btn-primary"` y `div` anidados, decidí no complicar más la lectura. Busqué una alternativa y acabé usando Pico.css, una librería sin clases que se importa como un archivo y le da a la página un aspecto cuidado sin tocar el HTML. Encima añadí un poco de CSS propio para los detalles.

Durante el desarrollo, MySQL ha dejado de arrancar varias veces, con errores de tablas internas dañadas y archivos que no coincidían entre sí, y he tenido que reconstruir la base de datos desde cero más de una vez. Me aseguraba de pulsar Stop antes de cerrar y aun así volvía a pasar.

Investigando, me di cuenta de que ocurría cuando apagaba y encendía el ordenador, pero no cuando lo suspendía, y todo apunta al Inicio rápido de Windows, que no apaga del todo el sistema y deja los archivos de MySQL a medias. La parte buena es que aprendí la importancia de tener el script de la base de datos y exportaciones al día: gracias a ellos, cada susto se quedó en un rato perdido y no en la práctica entera.

Lo que parecía "fácil" me ha llevado bastante más tiempo del que me gustaría reconocer. Me he peleado con el código, con los arrays y con los `foreach`, con mis propias costumbres de Java y con Xampp. Pero al final, quedo contento con el resultado: queda un programa listo y funcional para que los Reyes Magos tengan más fácil su tarea esta Navidad.
