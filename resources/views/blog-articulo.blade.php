@extends('layouts.academia')

@php
$articulos = [

'algebra-rapido' => [
    'titulo'   => '5 técnicas para resolver problemas de álgebra más rápido',
    'cat'      => 'Matemática',
    'color'    => '#1d4ed8',
    'bg'       => '#dbeafe',
    'fecha'    => '10 Jun 2026',
    'minutos'  => '5',
    'autor'    => 'Prof. Carlos Mendoza',
    'intro'    => 'El álgebra no es difícil: es un lenguaje. Y como todo lenguaje, se aprende con las técnicas correctas. Aquí te presentamos los métodos que nuestros docentes aplican en clase para que los conceptos entren a la primera.',
    'imagen'   => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => '1. Simplifica antes de operar', 'texto' => 'Antes de realizar cualquier operación, observa si puedes reducir la expresión. Busca factores comunes, términos semejantes o simplificaciones evidentes. El 90% de los errores se evitan simplificando primero. Ejemplo: en vez de resolver 4x + 8 = 20 directamente, divide todo entre 4: x + 2 = 5.'],
        ['titulo' => '2. Sustituye para verificar', 'texto' => 'Cuando obtengas un resultado, sustitúyelo en la ecuación original. Si los dos lados son iguales, tu respuesta es correcta. Este hábito te ahorará puntos en exámenes y eliminará la incertidumbre. Tarda solo 10 segundos y puede salvar tu nota.'],
        ['titulo' => '3. Factoriza siempre que puedas', 'texto' => 'La factorización es la herramienta más poderosa del álgebra. Si ves x² + 5x + 6, busca dos números que sumados den 5 y multiplicados den 6: son 2 y 3. Resultado: (x+2)(x+3). Una vez factorizada, la expresión se vuelve fácil de trabajar.'],
        ['titulo' => '4. Dibuja o representa gráficamente', 'texto' => 'El cerebro comprende mejor lo que puede visualizar. Cuando trabajes con funciones o sistemas de ecuaciones, esboza una gráfica rápida a mano. No tiene que ser perfecta — solo necesitas entender el comportamiento general. Verás cómo muchos errores desaparecen.'],
        ['titulo' => '5. Practica con tiempo limitado', 'texto' => 'En los exámenes de admisión, el tiempo es un factor clave. Entrénate resolviendo ejercicios con cronómetro: 2 minutos por problema es un buen estándar. Esto entrena tu mente para trabajar bajo presión y te da una ventaja real el día del examen.'],
    ],
    'consejo'  => 'El álgebra no se aprende leyendo — se aprende haciendo. Dedica al menos 30 minutos diarios a resolver ejercicios variados y notarás la diferencia en dos semanas.',
],

'vocabulario-ingles' => [
    'titulo'   => 'Cómo aprender vocabulario en inglés sin olvidarlo al día siguiente',
    'cat'      => 'Idiomas',
    'color'    => '#166534',
    'bg'       => '#dcfce7',
    'fecha'    => '5 Jun 2026',
    'minutos'  => '4',
    'autor'    => 'Prof. Ana Castillo',
    'intro'    => 'Aprender vocabulario en inglés no se trata de memorizar listas. Se trata de crear conexiones en tu cerebro que duren. La ciencia de la memoria nos da las claves.',
    'imagen'   => 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'El problema con las listas de vocabulario', 'texto' => 'La mayoría de estudiantes copia 20 palabras en una hoja, las repasa una vez y espera recordarlas. El cerebro no funciona así. Sin repetición espaciada ni contexto, olvidas el 70% en las primeras 24 horas. Esto se llama la "curva del olvido" de Ebbinghaus.'],
        ['titulo' => 'La repetición espaciada: cómo funciona', 'texto' => 'La repetición espaciada consiste en repasar una palabra justo antes de que tu cerebro la olvide. La primera vez que aprendes una palabra, la repasas al día siguiente. Luego en 3 días, luego en 7, luego en 21. Cada vez el intervalo es más largo porque la memoria se consolida.'],
        ['titulo' => 'Aprende palabras en contexto, no aisladas', 'texto' => 'En vez de memorizar "ephemeral = efímero", memoriza la frase "The beauty of cherry blossoms is ephemeral" (La belleza de los cerezos es efímera). El cerebro retiene mejor las palabras cuando están dentro de una historia o imagen mental.'],
        ['titulo' => 'Usa la técnica del "anclaje emocional"', 'texto' => 'Conecta cada palabra nueva con algo que te cause una emoción. Si aprendes "exhilarating" (emocionante/eufórico), piensa en el momento más emocionante de tu vida y di "That was exhilarating!". La emoción activa el hipocampo, la región del cerebro que consolida la memoria.'],
        ['titulo' => 'Herramientas recomendadas', 'texto' => 'Anki es la app más usada para repetición espaciada y es gratuita. Alternatively, Quizlet te permite crear tus propias tarjetas con imágenes. Lo más importante es la consistencia: 15 minutos diarios son más efectivos que 2 horas una vez por semana.'],
    ],
    'consejo'  => 'Meta realista: aprende 5 palabras nuevas por día. En un año tendrás 1,825 palabras nuevas — suficiente para alcanzar un nivel B2 en inglés.',
],

'herramientas-digitales' => [
    'titulo'   => 'Las herramientas digitales que todo estudiante debe conocer en 2026',
    'cat'      => 'Tecnología',
    'color'    => '#92400e',
    'bg'       => '#fef3c7',
    'fecha'    => '1 Jun 2026',
    'minutos'  => '6',
    'autor'    => 'Prof. Roberto Torres',
    'intro'    => 'En 2026, saber usar las herramientas digitales correctas ya no es opcional: es la diferencia entre un estudiante promedio y uno excelente. Estas son las que realmente marcan la diferencia.',
    'imagen'   => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Notion — Tu segunda mente', 'texto' => 'Notion es mucho más que un bloc de notas. Puedes crear tu propio sistema de apuntes, calendario académico, lista de tareas y base de datos de libros en un solo lugar. Es gratuito para estudiantes y sincroniza entre todos tus dispositivos. Úsalo para organizar cada materia en páginas separadas con subtemas.'],
        ['titulo' => 'Anki — Memoria a largo plazo', 'texto' => 'Anki es una aplicación de tarjetas de memoria con algoritmo de repetición espaciada. Importa temas de biología, historia o vocabulario en inglés y el sistema te pregunta justo antes de que olvides. Estudiantes de medicina lo usan para memorizar miles de conceptos con alta retención.'],
        ['titulo' => 'Wolfram Alpha — Tu calculadora con cerebro', 'texto' => 'Wolfram Alpha no solo resuelve ecuaciones: te muestra el proceso paso a paso. Es ideal para verificar ejercicios de álgebra, cálculo, estadística y física. La versión gratuita es suficiente para la mayoría de problemas preuniversitarios.'],
        ['titulo' => 'Pomodoro Timer — Concentración enfocada', 'texto' => 'Aplicaciones como Forest o Pomofocus usan la técnica Pomodoro para hacer que estudies en bloques de 25 minutos con descansos de 5. Está demostrado que el cerebro mantiene máxima concentración en intervalos cortos. Forest además planta árboles reales cuando completas sesiones.'],
        ['titulo' => 'Google Scholar — Fuentes académicas reales', 'texto' => 'Para trabajos de investigación, Google Scholar te da acceso a artículos científicos y libros académicos verificados. Aprende a usarlo con comillas para búsquedas exactas y el operador site: para limitar fuentes. Es gratis y disponible en español.'],
    ],
    'consejo'  => 'No intentes usar todas las herramientas a la vez. Elige una, domínala durante 2 semanas y luego agrega otra. La consistencia con pocas herramientas supera el caos con muchas.',
],

'ensayo-academico' => [
    'titulo'   => 'Cómo redactar un ensayo académico paso a paso',
    'cat'      => 'Comunicación',
    'color'    => '#6d28d9',
    'bg'       => '#ede9fe',
    'fecha'    => '28 May 2026',
    'minutos'  => '7',
    'autor'    => 'Prof. María Gutiérrez',
    'intro'    => 'Un buen ensayo no nace de la inspiración: nace de la estructura. Con el método correcto, cualquier estudiante puede escribir un ensayo que impresione, independientemente de si se considera "bueno para escribir".',
    'imagen'   => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Paso 1: Define tu tesis antes de escribir', 'texto' => 'La tesis es la idea central que defenderás. Debe ser específica, debatible y demostrable. Mala tesis: "La contaminación es mala". Buena tesis: "La minería informal en el Perú es el principal factor de contaminación del río Amazonas debido a tres razones demostrables". Escribe tu tesis primero y todo lo demás girará alrededor de ella.'],
        ['titulo' => 'Paso 2: La estructura clásica del ensayo', 'texto' => 'Todo ensayo académico tiene tres partes: Introducción (presenta el tema y la tesis), Desarrollo (3-5 párrafos, cada uno con un argumento + evidencia + análisis) y Conclusión (retoma la tesis y sintetiza los argumentos sin repetir palabra por palabra). Esta estructura funciona para cualquier materia.'],
        ['titulo' => 'Paso 3: Cada párrafo del desarrollo = 1 argumento', 'texto' => 'La regla de oro es: un párrafo, una idea. Empieza con la oración temática (la idea principal del párrafo), luego la evidencia (dato, cita, ejemplo), luego el análisis (por qué esa evidencia apoya tu tesis). Este método se llama PEA: Punto, Evidencia, Análisis.'],
        ['titulo' => 'Paso 4: Conecta las ideas con transiciones', 'texto' => 'Los conectores convierten un conjunto de párrafos sueltos en un ensayo cohesionado. Para agregar: "Además, Por otra parte, Asimismo". Para contrastar: "Sin embargo, No obstante, A pesar de". Para concluir: "En conclusión, Por lo tanto, En síntesis". Úsalos con moderación — uno por párrafo es suficiente.'],
        ['titulo' => 'Paso 5: Revisa en tres rondas', 'texto' => 'Primera ronda: contenido (¿defiendes bien tu tesis?). Segunda ronda: estructura (¿cada párrafo tiene punto, evidencia y análisis?). Tercera ronda: gramática y ortografía. Lee en voz alta en la última ronda — el oído detecta errores que el ojo no ve.'],
    ],
    'consejo'  => 'El primer borrador nunca es el ensayo final. Escribe rápido y sin juzgarte, luego revisa con calma. Un ensayo revisado tres veces vale diez veces más que uno escrito "perfecto" de corrido.',
],

'fisica-newton' => [
    'titulo'   => 'Física sin miedo: entendiendo las Leyes de Newton con ejemplos reales',
    'cat'      => 'Ciencias',
    'color'    => '#991b1b',
    'bg'       => '#fee2e2',
    'fecha'    => '20 May 2026',
    'minutos'  => '5',
    'autor'    => 'Prof. Luis Paredes',
    'intro'    => 'Las Leyes de Newton son la base de toda la física clásica. Una vez que las entiendes de verdad — no solo de memoria — todo lo demás tiene sentido. Y entenderlas es más sencillo de lo que crees.',
    'imagen'   => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Primera Ley: La ley de la pereza', 'texto' => 'Un objeto en reposo se queda en reposo, y uno en movimiento sigue moviéndose, a menos que una fuerza lo cambie. Ejemplo real: cuando el bus frena de golpe y tú vas hacia adelante — tu cuerpo quería seguir moviéndose. El cinturón de seguridad aplica la fuerza que te detiene. En el espacio, un cohete apagado seguiría moviéndose para siempre.'],
        ['titulo' => 'Segunda Ley: Fuerza = Masa × Aceleración', 'texto' => 'F = ma es la ecuación más importante de la mecánica. Significa que la aceleración que gana un objeto depende de qué tan fuerte lo empujas (F) y qué tan pesado es (m). Ejemplo: patear una pelota de fútbol vs patear una roca con la misma fuerza — la roca se mueve menos porque tiene más masa.'],
        ['titulo' => 'Tercera Ley: Acción y reacción', 'texto' => 'Por cada acción hay una reacción igual y opuesta. Cuando caminas, empujas el suelo hacia atrás, y el suelo te empuja hacia adelante. Los cohetes funcionan exactamente así: expulsan gas hacia abajo y el cohete sube. El recoil de un arma es otro ejemplo — el arma empuja la bala hacia adelante, la bala empuja el arma hacia atrás.'],
        ['titulo' => 'Cómo aplicarlas en problemas de examen', 'texto' => 'El 80% de los problemas de física en admisión sigue este proceso: identifica todas las fuerzas (diagrama de cuerpo libre), aplica la Segunda Ley (ΣF = ma), despeja la incógnita. Dibuja siempre el diagrama antes de escribir ecuaciones — visualizar las fuerzas es la clave.'],
        ['titulo' => 'Error común que cometen los estudiantes', 'texto' => 'Confundir fuerza con aceleración. Si un objeto se mueve a velocidad constante, la fuerza neta es cero — no significa que no haya fuerzas, sino que se cancelan. Un auto en la autopista a 100 km/h con aceleración cero tiene el motor y el roce en equilibrio. Esto confunde mucho en los exámenes.'],
    ],
    'consejo'  => 'Antes de memorizar las ecuaciones, entiende el concepto físico detrás. Primero visualiza, luego calcula. Un estudiante que entiende siempre supera al que solo memoriza.',
],

'fechas-historicas' => [
    'titulo'   => 'Cómo memorizar fechas históricas sin aburrirte en el intento',
    'cat'      => 'Historia',
    'color'    => '#065f46',
    'bg'       => '#d1fae5',
    'fecha'    => '15 May 2026',
    'minutos'  => '4',
    'autor'    => 'Prof. Patricia Rojas',
    'intro'    => 'Memorizar fechas no significa repetirlas hasta el cansancio. Significa crear historias en tu mente que hagan que las fechas sean imposibles de olvidar. Así es como lo hacen los mejores estudiantes.',
    'imagen'   => 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'El método de la historia conectada', 'texto' => 'En vez de memorizar fechas aisladas, conéctalas en una narrativa. "En 1492 Colón llegó a América, 10 años después (1502) Vespucio la llamó América, y 19 años más tarde (1521) Cortés conquistó México". Contar la historia como un relato hace que las fechas tengan sentido temporal y sean mucho más fáciles de recuperar.'],
        ['titulo' => 'La técnica de los palacios de la memoria', 'texto' => 'Imagina que caminas por tu casa. En la entrada está 1492 Colón. En la sala está 1810 la Independencia. En la cocina 1879 la Guerra del Pacífico. Al estudiar, "caminas" mentalmente por tu casa y las fechas aparecen naturalmente asociadas a lugares que conoces de memoria.'],
        ['titulo' => 'Agrupa por décadas o siglos', 'texto' => 'El cerebro organiza mejor la información en grupos. En vez de memorizar 20 fechas sueltas, sepáralas por período: siglo XVIII (1700-1799), siglo XIX (1800-1899). Dentro de cada siglo, identifica los 3-4 eventos más importantes. Esta jerarquía reduce la carga mental enormemente.'],
        ['titulo' => 'Crea rimas o acrónimos', 'texto' => '"En 1492, Colón llegó a pie" o "1821, el Perú ya es de Dios y no de España". Las rimas y los juegos con números activan el hemisferio derecho del cerebro, que tiene mayor capacidad de almacenamiento a largo plazo. Cuanto más absurda o graciosa sea la rima, mejor la recuerdas.'],
        ['titulo' => 'Flashcards con contexto visual', 'texto' => 'Crea tarjetas donde una cara tenga la fecha y la otra tenga un dibujo o imagen que represente el evento. No tiene que ser un buen dibujo — un garabato tuyo es más efectivo que una imagen descargada porque tu cerebro lo procesó activamente al hacerlo.'],
    ],
    'consejo'  => 'La historia es una novela, no una lista de datos. Lee los eventos como si fueran capítulos de un libro y las fechas aparecerán solas en tu mente cuando las necesites.',
],

'guia-algebra' => [
    'titulo'   => 'Guía para aprender álgebra desde cero en 30 días',
    'cat'      => 'Guía · Matemática',
    'color'    => '#1d4ed8',
    'bg'       => '#dbeafe',
    'fecha'    => '8 Jun 2026',
    'minutos'  => '15',
    'autor'    => 'Equipo Docente AT',
    'intro'    => 'Esta guía está diseñada para estudiantes que nunca han tenido álgebra o que quieren empezar desde cero con bases sólidas. Sigue el plan día a día y en 30 días tendrás un nivel preuniversitario real.',
    'imagen'   => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Semana 1 — Fundamentos (Días 1-7)', 'texto' => 'Días 1-2: Repaso de operaciones con números reales (suma, resta, multiplicación, división de enteros y fracciones). Días 3-4: Potencias y raíces cuadradas. Día 5: Orden de operaciones (PEMDAS). Días 6-7: Introducción a las variables y expresiones algebraicas. Ejercicio del día: 10 problemas cronometrados. Meta de la semana: operar con variables sin calculadora.'],
        ['titulo' => 'Semana 2 — Ecuaciones (Días 8-14)', 'texto' => 'Días 8-9: Ecuaciones de primer grado (ax + b = c). Días 10-11: Ecuaciones con fracciones y paréntesis. Día 12: Problemas de aplicación (edades, dinero, distancias). Días 13-14: Repaso general y autoevaluación. Meta de la semana: resolver cualquier ecuación de primer grado en menos de 2 minutos.'],
        ['titulo' => 'Semana 3 — Sistemas de Ecuaciones (Días 15-21)', 'texto' => 'Días 15-16: Sistemas de dos ecuaciones por igualación. Días 17-18: Método de sustitución. Días 19-20: Método de eliminación o reducción. Día 21: Problemas mixtos. Meta de la semana: identificar cuándo usar cada método y aplicarlo correctamente.'],
        ['titulo' => 'Semana 4 — Funciones y Gráficas (Días 22-30)', 'texto' => 'Días 22-23: Concepto de función y tabla de valores. Días 24-25: Función lineal (y = mx + b) y su gráfica. Días 26-27: Función cuadrática básica (y = x²). Días 28-29: Práctica de simulacros de examen. Día 30: Evaluación final completa. Meta de la semana: graficar funciones sin calculadora.'],
        ['titulo' => 'Recursos recomendados para este plan', 'texto' => 'Khan Academy (en español) para videos explicativos de cada tema. Wolfram Alpha para verificar tus respuestas. Los ejercicios del libro "Álgebra" de Paul Foerster o cualquier texto preuniversitario de tu academia. Recuerda: 45 minutos diarios es todo lo que necesitas si eres constante.'],
    ],
    'consejo'  => 'No saltes semanas aunque sientas que dominas el tema. Las bases sólidas son lo que diferencia al estudiante que logra ingresar a la universidad del que se queda a medias.',
],

'guia-horario' => [
    'titulo'   => 'Guía completa para crear tu horario de estudio semanal',
    'cat'      => 'Guía · Productividad',
    'color'    => '#92400e',
    'bg'       => '#fef3c7',
    'fecha'    => '3 Jun 2026',
    'minutos'  => '10',
    'autor'    => 'Equipo Docente AT',
    'intro'    => 'Un horario de estudios no es una camisa de fuerza — es tu estrategia personal para ganarle al tiempo. Sigue estos pasos y crea el tuyo en menos de una hora.',
    'imagen'   => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Paso 1: Audita tu tiempo real', 'texto' => 'Durante 3 días, anota todo lo que haces en bloques de 30 minutos. Incluye sueño, comidas, redes sociales, transporte. La mayoría de estudiantes descubre que tiene 3-4 horas "perdidas" al día que puede redirigir al estudio. No puedes gestionar lo que no mides.'],
        ['titulo' => 'Paso 2: Identifica tus horas pico', 'texto' => '¿Eres más productivo en la mañana o en la noche? ¿Después de comer te da sueño? Presta atención durante una semana y programa tus materias más difíciles en tu ventana de máxima concentración. Las materias fáciles o mecánicas déjalas para cuando estés más cansado.'],
        ['titulo' => 'Paso 3: Distribuye por prioridad', 'texto' => 'Clasifica tus materias en: (A) Las que pesan más en el examen, (B) Las que se te dan peor, (C) Las que te salen mejor. Asigna más horas a las de tipo A y B. Las de tipo C mantenlas sin descuidar. Una regla útil: si el examen tiene 30% de matemáticas, dedica el 30% de tu tiempo a matemáticas.'],
        ['titulo' => 'Paso 4: Aplica la técnica Pomodoro', 'texto' => 'Divide tu tiempo en bloques de 25 minutos de trabajo + 5 minutos de descanso (= 1 pomodoro). Cada 4 pomodoros, toma un descanso largo de 15-30 minutos. Pon el teléfono en silencio durante los 25 minutos. Esta técnica está basada en investigación neurocientífica y reduce significativamente la fatiga mental.'],
        ['titulo' => 'Paso 5: Reserva tiempo para revisar', 'texto' => 'El domingo, dedica 30 minutos a revisar lo aprendido durante la semana — no a estudiar cosas nuevas, sino a repasar. Este repaso semanal activa la repetición espaciada de forma natural y consolida lo aprendido. Además, te ayuda a identificar los temas donde necesitas refuerzo antes del siguiente ciclo.'],
    ],
    'consejo'  => 'El mejor horario es el que cumples, no el que se ve más impresionante en papel. Empieza con compromisos pequeños (1 hora al día) y auméntalos gradualmente.',
],

'guia-servidor' => [
    'titulo'   => 'Guía paso a paso para configurar tu primer servidor web',
    'cat'      => 'Guía · Tecnología',
    'color'    => '#6d28d9',
    'bg'       => '#ede9fe',
    'fecha'    => '25 May 2026',
    'minutos'  => '12',
    'autor'    => 'Prof. Roberto Torres',
    'intro'    => 'Configurar tu propio servidor web parece algo de expertos, pero con las instrucciones correctas cualquier estudiante puede tener su primer sitio web funcionando en un día.',
    'imagen'   => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Paso 1: Instalar XAMPP en Windows', 'texto' => 'XAMPP es un paquete que instala Apache (servidor web), MySQL (base de datos) y PHP en un solo click. Descárgalo desde apachefriends.org. Durante la instalación, selecciona Apache, MySQL y PHP. Instala en C:\xampp para evitar problemas de permisos. Una vez instalado, abre el Panel de Control de XAMPP y haz clic en Start en Apache y MySQL.'],
        ['titulo' => 'Paso 2: Crear tu primera base de datos', 'texto' => 'Con XAMPP funcionando, abre tu navegador y escribe localhost/phpmyadmin. Haz clic en "Nueva" en el panel izquierdo. Dale un nombre a tu base de datos (sin espacios, sin tildes). Selecciona "utf8_general_ci" como cotejamiento. Haz clic en Crear. Tu base de datos está lista para recibir tablas.'],
        ['titulo' => 'Paso 3: Poner tu sitio en la carpeta correcta', 'texto' => 'Todos los archivos que quieras servir con XAMPP deben ir en C:\xampp\htdocs. Crea una carpeta con el nombre de tu proyecto (ej: C:\xampp\htdocs\mi-sitio) y coloca ahí tu index.html o index.php. Para verlo en el navegador, escribe localhost/mi-sitio. Es así de simple.'],
        ['titulo' => 'Paso 4: Subir a un hosting gratuito', 'texto' => 'InfinityFree (infinityfree.com) ofrece hosting gratis con PHP y MySQL. Regístrate, crea una cuenta de hosting y recibirás acceso al File Manager. Comprime tu proyecto en un ZIP, súbelo al htdocs del hosting y extráelo. Configura el .env de tu proyecto con los datos de la base de datos que te proporciona el hosting.'],
        ['titulo' => 'Paso 5: Conectar un dominio personalizado', 'texto' => 'InfinityFree te da un subdominio gratuito (ej: tu-nombre.infinityfreeapp.com). Para un dominio propio (.com, .pe), compra uno en Namecheap o Porkbun (desde $10/año). En el panel de InfinityFree, ve a "Dominios" → "Agregar dominio" e ingresa el tuyo. Luego actualiza los DNS de tu dominio con los nameservers de InfinityFree. Listo en 24-48 horas.'],
    ],
    'consejo'  => 'No necesitas entender todo de una vez. Sigue los pasos en orden, y cuando algo no funcione, lee el error cuidadosamente — los mensajes de error son instrucciones disfrazadas.',
],

'guia-comprension' => [
    'titulo'   => 'Guía definitiva para mejorar tu comprensión lectora en 21 días',
    'cat'      => 'Guía · Comunicación',
    'color'    => '#065f46',
    'bg'       => '#d1fae5',
    'fecha'    => '18 May 2026',
    'minutos'  => '11',
    'autor'    => 'Prof. María Gutiérrez',
    'intro'    => 'La comprensión lectora es la habilidad académica más transversal que existe. Mejora en comunicación y automáticamente mejoras en historia, ciencias sociales e incluso en cómo entiendes los enunciados de matemáticas.',
    'imagen'   => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=1200&h=500&fit=crop',
    'secciones' => [
        ['titulo' => 'Semana 1: Diagnóstico y lectura activa (Días 1-7)', 'texto' => 'Día 1: Lee un texto de 400 palabras y responde preguntas de comprensión. Califica tus respuestas. Ese es tu nivel inicial. Días 2-7: Aprende la lectura activa: subraya la idea principal de cada párrafo, escribe en el margen de qué trata cada sección, identifica las palabras desconocidas y búscalas. Meta: leer 1 texto diario con este método.'],
        ['titulo' => 'Semana 2: Técnicas de inferencia (Días 8-14)', 'texto' => 'La inferencia es deducir lo que el autor no dice explícitamente. Ejercicio clave: después de cada párrafo, pregúntate "¿qué está tratando de decir realmente el autor?" y "¿qué conclusión puedo sacar de esto?". Las preguntas de comprensión más difíciles siempre piden inferencia, no información literal.'],
        ['titulo' => 'Semana 3: Velocidad y vocabulario (Días 15-21)', 'texto' => 'Días 15-17: Practica lectura por grupos de palabras (no palabra por palabra). Cubre el texto con una tarjeta y ve descubriéndolo línea por línea de forma controlada. Días 18-19: Aprende 5 palabras nuevas por día de los textos que lees. Días 20-21: Simulacros cronometrados. Meta: aumentar tu velocidad lectora al menos un 20%.'],
        ['titulo' => 'Tipos de preguntas en los exámenes de admisión', 'texto' => 'Preguntas literales: la respuesta está directamente en el texto (fáciles). Preguntas inferenciales: debes deducir la respuesta (moderadas). Preguntas de intención del autor: ¿para qué escribió esto? (difíciles). Preguntas de vocabulario en contexto: ¿qué significa esta palabra en este párrafo? (moderadas). Identifica el tipo antes de responder.'],
        ['titulo' => 'Textos recomendados para practicar', 'texto' => 'Semana 1: artículos periodísticos de El Comercio o La República. Semana 2: ensayos cortos de autores peruanos (Vargas Llosa tiene artículos accesibles). Semana 3: exámenes anteriores de admisión de San Marcos o PUCP (disponibles en sus webs). Progresa en dificultad gradualmente.'],
    ],
    'consejo'  => 'Leer más no te hace mejor lector — leer con atención sí. 20 minutos de lectura activa al día superan a 2 horas de lectura pasiva. La calidad de la atención es lo que genera el cambio.',
],

];

$articulo = $articulos[$slug] ?? null;
if (!$articulo) abort(404);
@endphp

@push('styles')
<style>
    .art-hero { position: relative; height: 420px; overflow: hidden; }
    .art-hero img { width: 100%; height: 100%; object-fit: cover; }
    .art-hero-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(10,15,30,.92) 40%, rgba(10,15,30,.3) 100%); }
    .art-hero-content { position: absolute; bottom: 0; left: 0; right: 0; padding: 40px; }
    .art-cat { font-size: .72rem; font-weight: 700; padding: 4px 14px; border-radius: 50px; display: inline-block; margin-bottom: 14px; }
    .art-titulo { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 800; color: #fff; line-height: 1.25; margin-bottom: 14px; }
    .art-meta { font-size: .78rem; color: rgba(255,255,255,.5); }
    .art-meta span { margin-right: 16px; }

    .art-body { max-width: 740px; margin: 0 auto; padding: 50px 20px; }
    .art-intro { font-size: 1.13rem; color: #374151; line-height: 1.75; font-weight: 400; border-left: 4px solid #f59e0b; padding-left: 20px; margin-bottom: 40px; }
    .art-seccion h4 { font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 36px 0 12px; }
    .art-seccion p  { font-size: .95rem; color: #4b5563; line-height: 1.8; }
    .art-consejo { background: linear-gradient(135deg,#0f172a,#1e3a5f); border-radius: 16px; padding: 28px 32px; margin-top: 40px; }
    .art-consejo p { color: rgba(255,255,255,.85); font-size: .92rem; line-height: 1.7; margin: 0; }
    .art-consejo strong { color: #f59e0b; }

    .art-sidebar { position: sticky; top: 100px; }
    .sidebar-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,.07); margin-bottom: 20px; }
    .sidebar-card h6 { font-weight: 700; font-size: .85rem; color: #0f172a; margin-bottom: 14px; border-bottom: 2px solid #f59e0b; padding-bottom: 8px; }
    .art-related a { display: block; font-size: .82rem; color: #374151; text-decoration: none; padding: 6px 0; border-bottom: 1px solid #f1f5f9; transition: color .2s; }
    .art-related a:hover { color: #f59e0b; }
    .art-related a:last-child { border-bottom: none; }

    .breadcrumb-art { background: #f8fafc; padding: 12px 0; border-bottom: 1px solid #e5e7eb; }
    .breadcrumb-art .container { font-size: .78rem; color: #94a3b8; }
    .breadcrumb-art a { color: #64748b; text-decoration: none; }
    .breadcrumb-art a:hover { color: #f59e0b; }
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<div class="breadcrumb-art">
    <div class="container">
        <a href="{{ route('inicio') }}">Inicio</a> &nbsp;/&nbsp;
        <a href="{{ route('blog') }}">Blog</a> &nbsp;/&nbsp;
        <span style="color:#0f172a">{{ Str::limit($articulo['titulo'], 50) }}</span>
    </div>
</div>

{{-- Hero imagen --}}
<div class="art-hero">
    <img src="{{ $articulo['imagen'] }}" alt="{{ $articulo['titulo'] }}">
    <div class="art-hero-overlay"></div>
    <div class="art-hero-content">
        <div class="container">
            <span class="art-cat" style="background:{{ $articulo['bg'] }};color:{{ $articulo['color'] }}">
                {{ $articulo['cat'] }}
            </span>
            <h1 class="art-titulo">{{ $articulo['titulo'] }}</h1>
            <div class="art-meta">
                <span><i class="bi bi-calendar3 me-1"></i>{{ $articulo['fecha'] }}</span>
                <span><i class="bi bi-clock me-1"></i>{{ $articulo['minutos'] }} min lectura</span>
                <span><i class="bi bi-person me-1"></i>{{ $articulo['autor'] }}</span>
            </div>
        </div>
    </div>
</div>

<section style="background:#f8fafc;padding:50px 0">
<div class="container">
<div class="row g-5">

    {{-- Contenido principal --}}
    <div class="col-lg-8">
        <div class="art-body" style="max-width:100%;padding:0">

            <p class="art-intro">{{ $articulo['intro'] }}</p>

            @foreach($articulo['secciones'] as $sec)
            <div class="art-seccion">
                <h4>{{ $sec['titulo'] }}</h4>
                <p>{{ $sec['texto'] }}</p>
            </div>
            @endforeach

            <div class="art-consejo">
                <div class="d-flex align-items-start gap-3">
                    <span style="font-size:1.8rem;flex-shrink:0">💡</span>
                    <div>
                        <strong style="display:block;margin-bottom:8px;font-size:.85rem;text-transform:uppercase;letter-spacing:.5px">Consejo del docente</strong>
                        <p>{{ $articulo['consejo'] }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-5 pt-4" style="border-top:1px solid #e5e7eb">
                <a href="{{ route('blog') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Blog
                </a>
                <a href="{{ route('inscripcion') }}" class="btn btn-sm rounded-pill px-4 fw-bold" style="background:#f59e0b;color:#0f172a">
                    <i class="bi bi-mortarboard me-1"></i> Quiero estudiar aquí
                </a>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="art-sidebar">
            <div class="sidebar-card">
                <h6><i class="bi bi-journal-richtext me-2" style="color:#f59e0b"></i>Más artículos</h6>
                <div class="art-related">
                    <a href="{{ route('blog.show','algebra-rapido') }}"><i class="bi bi-chevron-right me-1"></i>5 técnicas para álgebra más rápido</a>
                    <a href="{{ route('blog.show','vocabulario-ingles') }}"><i class="bi bi-chevron-right me-1"></i>Vocabulario en inglés sin olvidarlo</a>
                    <a href="{{ route('blog.show','herramientas-digitales') }}"><i class="bi bi-chevron-right me-1"></i>Herramientas digitales 2026</a>
                    <a href="{{ route('blog.show','ensayo-academico') }}"><i class="bi bi-chevron-right me-1"></i>Redactar un ensayo académico</a>
                    <a href="{{ route('blog.show','fisica-newton') }}"><i class="bi bi-chevron-right me-1"></i>Física sin miedo: Leyes de Newton</a>
                    <a href="{{ route('blog.show','fechas-historicas') }}"><i class="bi bi-chevron-right me-1"></i>Memorizar fechas históricas</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h6><i class="bi bi-map me-2" style="color:#f59e0b"></i>Guías paso a paso</h6>
                <div class="art-related">
                    <a href="{{ route('blog.show','guia-algebra') }}"><i class="bi bi-chevron-right me-1"></i>Álgebra desde cero en 30 días</a>
                    <a href="{{ route('blog.show','guia-horario') }}"><i class="bi bi-chevron-right me-1"></i>Tu horario de estudio semanal</a>
                    <a href="{{ route('blog.show','guia-servidor') }}"><i class="bi bi-chevron-right me-1"></i>Configurar tu primer servidor web</a>
                    <a href="{{ route('blog.show','guia-comprension') }}"><i class="bi bi-chevron-right me-1"></i>Comprensión lectora en 21 días</a>
                </div>
            </div>
            <div class="sidebar-card" style="background:linear-gradient(135deg,#0f172a,#1e3a5f);color:#fff">
                <h6 style="color:#f59e0b;border-color:rgba(245,158,11,.3)">¿Quieres aprender más?</h6>
                <p style="font-size:.82rem;color:rgba(255,255,255,.7);margin-bottom:16px">Inscríbete en Academia Triunfadores y lleva tu nivel académico al siguiente nivel.</p>
                <a href="{{ route('inscripcion') }}" class="btn btn-sm w-100 fw-bold rounded-pill" style="background:#f59e0b;color:#0f172a">
                    Ver cursos disponibles
                </a>
            </div>
        </div>
    </div>

</div>
</div>
</section>

@endsection
