-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2025 at 05:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penepole-filter-website-live-29-4-25`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `is_published` enum('true','false') NOT NULL DEFAULT 'false',
  `publish_date` varchar(191) DEFAULT NULL,
  `featured_image` varchar(191) DEFAULT NULL,
  `en_title` varchar(191) DEFAULT NULL,
  `en_content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `user_id`, `title`, `slug`, `content`, `is_published`, `publish_date`, `featured_image`, `en_title`, `en_content`, `created_at`, `updated_at`) VALUES
(2, 2, 'El Origen del Agua en la Tierra: ¿Cómo Llegó la Primera Molécula a Nuestro Planeta?', 'el-origen-del-agua-en-la-tierra-como-llego-la-primera-molecula-a-nuestro-planeta', '<h2 class=\"ql-align-justify\"><strong style=\"color: black;\">Introducción</strong></h2><p class=\"ql-align-justify\"><br></p><p><span style=\"color: black;\">Recuerdas que desde pequeños nos han dicho que el agua es uno de los principales constituyentes de la tierra, a tal grado que el agua cubre cerca del 70% del planeta, así es, casi ¾ partes del planeta están cubierto por agua</span><sup style=\"color: black;\">1</sup><span style=\"color: black;\">.te pr</span><sup style=\"color: black;\">1</sup><span style=\"color: black;\">.eguntarás, ¿y de donde salió tanta agua? Aunque mucho se ha estudiado al respecto, la pregunta está aún lejos de ser respondida. </span></p><p class=\"ql-align-justify\">	                 </p><p class=\"ql-align-justify\"><span style=\"color: black;\">Los científicos han estudiado mucho este tema y han llegado a ciertas hipótesis que intentan explicar cómo es que la Tierra tiene agua. Antes de continuar, recordemos que una hipótesis es una posible explicación a algo que nos interesa conocer, pero que ésta aún no ha sido aceptada</span><sup style=\"color: black;\">2</sup><span style=\"color: black;\">. La cuestión es que se han establecido posibles explicaciones y estas se han relacionado con la astronomía, la geología y la química cósmica.&nbsp;</span></p><p><br></p><p><img src=\"https://awitazul.com/storage/blog-content-image/1745517858-fc9259e258.jpg\"></p><h5><span style=\"color: black;\">Imagen de wikiimages-1897 en pixabay.com. content=11015&nbsp;</span></h5><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Así que continúa leyendo para que te contemos cuales podrían haber sido las fuentes originales del agua en la Tierra. </span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">&nbsp;</span></p><h2 class=\"ql-align-justify\"><strong style=\"color: black;\">Hipótesis Científicas Sobre el Origen del agua en la Tierra</strong></h2><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Como sabes, el planeta Tierra se formó, junto con el Sol y el resto de los componentes de nuestro sistema solar, hace unos 4 mil 500 millones de años, cuando una gran nube de gas y polvo se contrajo y en su centro se formó el Sol. Los planetas se originaron a su vez a partir de un disco del material del que se formó el Sol que fue expulsado hacia el espacio</span><sup style=\"color: black;\">3</sup><span style=\"color: black;\">. En dicho disco ocurrieron choques entre el material que se encontraba ahí y algunos trozos fueron uniéndose y los diferentes planetas fueron apareciendo. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">¿Y para que recordamos esto? Simplemente para tener en mente que cuando nuestro planeta se formó sus condiciones eran muy diferentes a las de hoy en día y su química también ya que fueron trozos de material espacial que fueron uniéndose y al hacerlo se dio lugar a reacciones químicas y cambios físicos que moldearon lo que hoy es la Tierra. </span></p><p class=\"ql-align-justify\">	<span style=\"color: black;\">&nbsp;</span></p><p class=\"ql-align-justify\"><strong style=\"color: black;\">1.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Origen endógeno del agua</strong></p><p class=\"ql-align-justify\"><span style=\"color: black;\">No perdamos de vista el punto importante, ¿de dónde viene el agua que hay en la Tierra? Bueno, algunas de las explicaciones mencionan que el agua ya estaba presente en la Tierra desde el principio</span><sup style=\"color: black;\">5</sup><span style=\"color: black;\">, y a estas se les conocen como teorías endógenas y principalmente nos dicen que:</span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">a.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Había agua atrapada en el material que fue formando la Tierra y se fue liberando poco a poco. </span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">b.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Que en el interior de la Tierra había hidrógeno y oxígeno y que estos fueron emitidos al exterior a través de erupciones volcánicas y ya estando en el exterior estas moléculas se combinaron y formaron agua. &nbsp;</span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">c.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Que el vapor de agua que iba dejando el manto se condensó y así se originaron las primeras lluvias. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Algunas evidencias que soportan estas explicaciones son:</span></p><p class=\"ql-align-justify\">	</p><p class=\"ql-align-justify\"><span style=\"color: black;\">El análisis de la proporción de Deuterio/Hidrógeno del agua. Imagina esto, una molécula puede tener ligeras variaciones, como el número de neutrones que presenta, cuando se da este cambio se dice que una versión de la primera molécula, pero no es exactamente igual, sino que es más pesada ya que tiene más neutrones, a eso se le llama un isótopo</span><sup style=\"color: black;\">4</sup><span style=\"color: black;\">. Cuando se analiza la cantidad de deuterio D (un isótopo del hidrógeno) y el hidrógeno H “normal” se puede determinar de donde viene esa molécula. Lo mismo sucede al analizar el oxígeno. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Entonces, en el caso del agua de los océanos, la proporción de D/H de la Tierra es intermedia entra la que se presenta en los cometas (alta en deuterio) y la del hidrógeno solar (baja en deuterio). Estos nos indica que el agua no solo proviene de los cometas, sino que también pudo estar presente en los materiales que dieron origen a la Tierra. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Por otro lado, el agua encontrada en inclusiones fundidas en rocas del manto terrestre muestra una firma isotópica (relación de isótopos) similar a la del agua oceánica, lo que indica que posiblemente ya estaba presente durante la formación del planeta. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Un segundo, ¿inclusiones fundidas? esto hace referencia a pequeñas cantidades de material fundido (magma o líquido silicatado) que quedan atrapadas dentro de cristales minerales cuando estos se forman en condiciones volcánicas</span><sup style=\"color: black;\">6</sup><span style=\"color: black;\">. Estas inclusiones actúan como \"cápsulas del tiempo\" químicas, preservando la composición original del magma antes de que se enfríe y solidifique.</span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><img src=\"https://awitazul.com/storage/blog-content-image/1745517944-d9baa0551b.jpg\"></p><p><span style=\"color: black;\">Imagen de wikiimages-1897 en pixabay.com. Content =67574</span></p><p><br></p><p><br></p><p><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Entonces, hay evidencias de que el agua si estaba en la Tierra desde su formación, solo que separada en moléculas que posteriormente se unirían debido a los cambios que se llevaron a cabo conforme ésta se iba enfriando. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><strong style=\"color: black;\">2.Origen extraterrestre del agua. </strong></p><p class=\"ql-align-justify\">	</p><p class=\"ql-align-justify\"><span style=\"color: black;\">Por el otro lado, están las teorías que sostienen que el agua tiene un origen extraterrestre</span><sup style=\"color: black;\">7</sup><span style=\"color: black;\"> y llegó a la Tierra gracias a alguno de los siguientes mecanismos: </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\">	<span style=\"color: black;\">a. Asteroides carbonáceos, que son restos rocosos de la formación del sistema solar y son ricos en minerales hidratados. Dentro de estos se pueden señalar a los meteoritos condríticos, que se cree son materiales primitivos del sistema solar, y sus minerales hidratados tienen proporciones isotópicas similares a las del agua terrestre. Esto indica que el agua pudo haber estado presente en los bloques constitutivos de la Tierra. </span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">&nbsp;</span>	<span style=\"color: black;\">b.</span> <span style=\"color: black;\">Cometas. Los cometas son bolas de hielo sucio provenientes del espacio. Sin embargo, se ha estudiado que el porcentaje del agua que pudieron haber aportado a la Tierra fue muy pequeño.&nbsp;</span></p><p><br></p><p><img src=\"https://awitazul.com/storage/blog-content-image/1745517998-e9d6c2b633.jpg\"></p><p><em style=\"color: black;\">Imagen de supra-1797466 en pixabay.com. Content=1436951</em></p><p><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">En ambos casos, el agua no debió llegar en su forma líquida sino a través de minerales hidratados que liberaron el agua al calentarse tras su impacto contra la Tierra. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Esta teoría es soportada por el análisis de la relación Hidrógeno/Deuterio que se ha realizado en diferentes cometas y que aporta pruebas de que al menos parte del agua que hay hoy en día en la tierra viene del espacio exterior</span><sup style=\"color: black;\">8, 9</sup><span style=\"color: black;\">. </span></p><p><span style=\"color: black;\">&nbsp;</span></p><h2 class=\"ql-align-justify\"><strong style=\"color: black;\">Y hubo agua y entonces ¿Qué sucedió?</strong></h2><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Independientemente de cuál fuera el origen del agua, su presencia literalmente cambio todo en la Tierra. Veamos a que nos referimos con esto. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">En primer lugar, podemos mencionar que la presencia del agua en la Tierra modificó la atmosfera de la misma principalmente como resultado del ciclo hidrológico de evaporación-condensación-precipitación. Al evaporarse y subir a la atmosfera el vapor de agua conforma un gas de efecto invernadero que capta el calor que se emana de la Tierra y lo retiene permitiendo que la Tierra se mantenga caliente</span><sup style=\"color: black;\">10</sup><span style=\"color: black;\">. Cuando este vapor se enfría se condensa y forma las nubes que posteriormente generaran precipitación (lluvia) la cual es la responsable de parte de la erosión y modificación del paisaje.&nbsp;</span></p><p class=\"ql-align-justify\"><br></p><p><img src=\"https://awitazul.com/storage/blog-content-image/1745518144-43b6349c34.jpg\"></p><p><em style=\"color: black;\">&nbsp;Imagen de Enrique en pixabay.com. Content=8039089</em></p><p><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">En segundo lugar, el agua fluye y en su movimiento erosiona la piedra y el suelo lo que genera cambios en su distribución y forma. Estos movimientos dieron lugar a diversas formaciones, como los deltas de los ríos, y fueron alterando la forma e incluso la composición de los suelos ya que parte de los materiales que se arrastran desde zonas altas se acumulan junto con los sedimentos de las zonas en donde escurre el agua.</span></p><p><br></p><p><img src=\"https://awitazul.com/storage/blog-content-image/1745518240-8289f8b9c3.jpg\"></p><p><em style=\"color: black;\">Imagen de Enrique en pixabay.com. Content 7600574</em></p><p><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Y bueno, la presencia del agua fue la responsable de que apareciera la vida en la Tierra ya que la molécula de agua sirvió como catalizador de las diversas reacciones que llevaron a la aparición de las primeras moléculas, de los organismos mas primitivos y de ahí, hasta llegar a toda la radiación de animales y plantas que cubrió la Tierra. Es importante resaltar aquí que en un principio el agua en la Tierra no era dulce, sino mas bien salada debido a las sales que se disolvieron en ella por los procesos geológicos y químicos que se fueron dando lugar hasta su aparición. </span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">&nbsp;&nbsp;</span></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Si te interesa conocer cuando fue que se dio esta división entre el agua dulce y salada te invitamos a leer nuestro siguiente blog en donde hablaremos de este tema. </span></p><p class=\"ql-align-justify\"><br></p><h2 class=\"ql-align-justify\"><strong style=\"color: black;\">Conclusión</strong></h2><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Entonces, a pesar de que no se ha aclarado de manera precisa cual fue el origen del agua en la Tierra, se cuentan con evidencias que apoyan que esta estaba desde un principio o que vino del espacio. De hecho, en años recientes se ha desarrollado una teoría que maneja que el origen fue mixto, y esto aclara muchas de las dudas que hasta el día de hoy quedan tanto en las teorías endógenos como exógenas. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Lo que sí es claro, es que el agua en la Tierra vino a cambiar completamente la historia, se modifico el paisaje, se alteraron estructuras, hubo cambios químicos y también, se dio el inicio de la vida en nuestro planeta, y todo gracias al agua. </span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\">Así que recuerda, la próxima vez que tomes un vaso de agua estarás bebiendo un sorbo de historia de nuestro planeta y, si la teoría del origen extraterrestre del agua son las acertadas, estarás bebiendo agua que es incluso MAS ANTIGUA QUE EL SOL. </span></p><p class=\"ql-align-justify\"><strong style=\"color: black;\">&nbsp;</strong></p><p class=\"ql-align-justify\"><strong style=\"color: black;\">&nbsp;</strong></p><p class=\"ql-align-justify\"><strong style=\"color: black;\">*&nbsp;DATO INTERESANTE:</strong></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><span style=\"color: black;\"><span class=\"ql-cursor\">﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿</span>Sabias que los cosmoquímicos que son aquellos investigadores que se encargan del estudio de la composición química de la materia en el sistema solar. La cosmoquímica es una extensión de la geoquímica moderna, una disciplina bien definida de las ciencias de la Tierra, que utiliza los principios de la química y la geología para explicar la composición y dinámica de los elementos químicos en nuestro planeta.&nbsp;</span></p><p><br></p><p><br></p><p><br></p><p><em style=\"color: black;\">1.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Greshko, M. 2025. Explicando el planeta Tierra. National Geographic. Recuperado de la URL: </em><a href=\"https://www.nationalgeographic.es/espacio/explicando-el-planeta-tierra\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://www.nationalgeographic.es/espacio/explicando-el-planeta-tierra</em></a><em style=\"color: black;\">. Consultado en 2025. </em></p><p><em style=\"color: black;\">2.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Merriam-Wester. 2025. Dictionary. Recuperado de la URL:</em><a href=\"https://www.merriam-webster.com/dictionary/hypothesis\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://www.merriam-webster.com/dictionary/hypothesis</em></a><em style=\"color: black;\">. Consultado en 2025.</em></p><p><em style=\"color: black;\">3.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Geologyscience. 2024. &nbsp;Formation of the Earth. Recuperado de la URL: </em><a href=\"https://geologyscience.com/geology-branches/historical%20geology/formation-of-earth/\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://geologyscience.com/geology-branches/historical%20geology/formation-of-earth/</em></a><em style=\"color: black;\">. Consultado en 2025</em></p><p><em style=\"color: black;\">4.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Murguía Flores, F. y Murray-Tortarolo, G.N. 2018. Isotopos: los gemelos gordos de los elementos químicos. Revista Digital Universitaria (RDU). Vol. 19, núm. 5 septiembre-octubre. Recuperado de la URL: </em><a href=\"http://doi.org/10.22201/codeic.16076079e.2018.v19n5.a5\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>http://doi.org/10.22201/codeic.16076079e.2018.v19n5.a5</em></a><em style=\"color: black;\">. Consultado en 2025.</em></p><p><em style=\"color: black;\">5.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Turekian, K.K. 2001. Origin of the Oceans. Yale University, New Haven, CT, USA. Academic Press. Recuperado de la URL: http://doi:10.1006/rwos.2001.0417. Consultado en 2025. </em></p><p><em style=\"color: black;\">6.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mangas, V.J. y Sierra, S.J. 1991. Las inclusiones fluidas: método de análisis e interpretación. Centro de Estudios Ramon Areces (CERASA). Recuperado de la URL: </em><a href=\"http://dialnet.unirioja.es/servlet/articulo?codigo=8780429\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>http://dialnet.unirioja.es/servlet/articulo?codigo=8780429</em></a><em style=\"color: black;\">. Consultado en 2025.</em></p><p><em style=\"color: black;\">7.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ESA. 2009. Han traído los cometas el agua de los océanos? </em><a href=\"https://www.esa.int/\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>ESA</em></a><em style=\"color: black;\"> / </em><a href=\"https://www.esa.int/Space_in_Member_States\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>Space in Member States</em></a><em style=\"color: black;\"> / </em><a href=\"https://www.esa.int/Space_in_Member_States/Spain\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>Spain</em></a><em style=\"color: black;\">. Recuperado de la URL: </em><a href=\"https://www.esa.int/Space_in_Member_States/Spain/Han_traido_los_cometas_el_agua_de_lo%20oceanos\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://www.esa.int/Space_in_Member_States/Spain/Han_traido_los_cometas_el_agua_de_lo oceanos</em></a><em style=\"color: black;\">. Consultado en 2025. </em></p><p><em style=\"color: black;\">8.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Garay, J. 2024. Una parte del agua de nuestro planeta es extraterrestre: nueva evidencia confirma la teoría. WIRED. Recuperado de la URL: </em><a href=\"https://es.wired.com/articulos/una-parte-del-agua-de-nuestro-planeta-es-extraterrestre-nueva-evidencia-confirma-la-teoria\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://es.wired.com/articulos/una-parte-del-agua-de-nuestro-planeta-es-extraterrestre-nueva-evidencia-confirma-la-teoria</em></a><em style=\"color: black;\">. Consultado en 2025.</em></p><p><em style=\"color: black;\">9.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The Guardian. 2021. Out of this world: did Earth’s water come from icy comets and grains of space dust? Recuperado de la URL: </em><a href=\"https://www.theguardian.com/science/2021/dec/11/did-earths-water-come-from-icy-comets-and-grains-of-space-dust\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://www.theguardian.com/science/2021/dec/11/did-earths-water-come-from-icy-comets-and-grains-of-space-dust</em></a><em style=\"color: black;\">.&nbsp;Consultado en 2025.</em></p><p><em style=\"color: black;\">10.&nbsp;&nbsp;</em><a href=\"http://www.si.edu/\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>Smithsonian Environmental Research Center. 2025. </em></a><em style=\"color: black;\">My, how we have changed. Smithsonian Environmental Research Center. Recuperado de la URL: </em><a href=\"https://forces.si.edu/atmosphere/02_02_00.html\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"color: black;\"><em>https://forces.si.edu/atmosphere/02_02_00.html</em></a><em style=\"color: black;\">. Consultado en 2025. </em></p><p><br></p><p><br></p>', 'true', '2025-04-22', 'https://awitazul.com/featured-image/1745350765a9d784793b.png', 'Coming soon', '<p>Coming soon </p>', '2025-04-22 15:39:25', '2025-04-29 23:28:14'),
(8, 1, 'Deleniti veniam mai', 'deleniti-veniam-mai', '<p>daw adwd ad waddwad<sup>23</sup> adw wdaw da awdwa</p><p>dawdawdawdaw</p><p>dawdawdawd1212</p><p><br></p><p><br></p><p><br></p><p><br></p><p><br></p><p>dawdawdawd</p><p>dawdawdaw</p><p><br></p><p><br></p><p><br></p><p>dawdawdawd</p><p>11sqwdaw<sup>1 </sup>dawdd awd awd</p><p><br></p><p><br></p><p>daww dad<sup>we3we</sup>dawdaw</p>', 'true', '1974-10-19', 'http://127.0.0.1:8000/featured-image/1745911575ad9fbbcea0.png', 'Itaque est sit culp', '<p>dawd</p>', '2025-04-28 21:56:15', '2025-04-28 23:31:46');

-- --------------------------------------------------------

--
-- Table structure for table `blog_blog_category`
--

CREATE TABLE `blog_blog_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_blog_category`
--

INSERT INTO `blog_blog_category` (`id`, `blog_id`, `blog_category_id`, `created_at`, `updated_at`) VALUES
(8, 2, 3, NULL, NULL),
(9, 8, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `en_name` varchar(191) DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `user_id`, `name`, `en_name`, `slug`, `created_at`, `updated_at`) VALUES
(3, 2, 'Agua', 'Water', 'agua', '2025-04-24 14:50:26', '2025-04-24 14:50:26');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `guest_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_seos`
--

CREATE TABLE `blog_seos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `en_title` varchar(191) DEFAULT NULL,
  `en_description` text DEFAULT NULL,
  `en_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_seos`
--

INSERT INTO `blog_seos` (`id`, `blog_id`, `title`, `description`, `keywords`, `en_title`, `en_description`, `en_keywords`, `created_at`, `updated_at`) VALUES
(2, 2, 'El Origen del Agua en la Tierra: ¿Cómo Llegó la Primera Molécula a Nuestro Planeta?', 'Blog', 'blog', 'A', 'A', 'A', '2025-04-22 15:39:25', '2025-04-22 15:39:25'),
(8, 8, 'Dolore asperiores il', 'Reprehenderit explic', 'Eveniet est mollit', 'Et rerum quia tenetu', 'Sint magni qui tene', 'Aliquip sint dolor c', '2025-04-28 21:56:15', '2025-04-28 21:56:15');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visible_priority_no` int(11) NOT NULL DEFAULT 0,
  `name` varchar(191) DEFAULT NULL,
  `en_name` varchar(191) DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `visible_priority_no`, `name`, `en_name`, `slug`, `created_at`, `updated_at`) VALUES
(2, 1, 'Sistemas de filtración de agua', 'Water filtration systems', 'sistemas-de-filtracion-de-agua', '2025-01-25 04:20:43', '2025-04-15 18:15:07'),
(3, 3, 'Cartuchos', 'Cartridges', 'cartuchos', '2025-01-25 04:20:50', '2025-04-15 18:15:34'),
(4, 4, 'Repuestos', 'Spare parts', 'repuestos', '2025-01-25 04:21:00', '2025-04-15 18:15:50'),
(5, 5, 'Accesorios para la cocina', 'Kitchen accessories', 'accesorios-para-la-cocina', '2025-03-05 19:17:04', '2025-04-15 18:16:03'),
(6, 2, 'Sistemas de purificación de agua', 'Water purification systems', 'sistemas-de-purificacion-de-agua', '2025-03-27 21:35:01', '2025-04-15 18:15:22');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `subject` enum('review','suggestion','price enquiry') NOT NULL DEFAULT 'review',
  `message` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `product_id`, `name`, `email`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'test', 'shaivroy1@gmail.com', 'price enquiry', 'can you give me at lo wprice', 'rejected', '2025-03-07 12:14:20', '2025-03-07 12:16:44'),
(2, 3, 'Sandra Alvarado', 'jooecaro6374@hotmail.com', 'review', 'Tengo este filtro desde hace años y me encanta lo practico que es. El Sr. Jorge sempre esta atento a la fecha del cambio de cartucho y a cualquier detalle que surga con el filtro. La atencion siempre ha sido maravillosa .', 'pending', '2025-04-03 18:27:53', '2025-04-03 18:27:53'),
(3, 3, 'Sandra Alvarado', 'jooecaro6374@hotmail.com', 'review', 'Tengo este filtro desde hace años y me encanta lo practico que es. El Sr. Jorge sempre esta atento a la fecha del cambio de cartucho y a cualquier detalle que surga con el filtro. La atencion siempre ha sido maravillosa .', 'pending', '2025-04-03 18:27:53', '2025-04-03 18:27:53'),
(4, NULL, 'shaiv', 'shaivroy1@gmail.com', 'review', 'Please remove socks', 'pending', '2025-04-07 08:36:38', '2025-04-07 08:36:38'),
(5, NULL, 'shaiv', 'shaivroy1@gmail.com', 'review', 'Please remove socks', 'pending', '2025-04-07 08:36:44', '2025-04-07 08:36:44'),
(6, NULL, 'Pritam Makwana', 'pritam@codehunger.in', 'suggestion', 'hello world', 'pending', '2025-04-07 09:35:24', '2025-04-07 09:35:24'),
(7, NULL, 'Pritam Makwana', 'pritam@codehunger.in', 'suggestion', 'daw adwawd', 'pending', '2025-04-07 09:35:58', '2025-04-07 09:35:58'),
(8, NULL, 'KRITI KUMARI', 'zcartwright@yahoo.com', 'suggestion', 'test saadfsf', 'approved', '2025-04-07 14:52:48', '2025-04-07 14:54:29'),
(9, 2, 'Lilia Carrasco', 'jopecaro6374@hotmail.com', 'review', 'El Sr. Jorge siempre esta al pendiente del cambio de mi cartucho y me ha traido esta manguera para remplazar la mía vieja y funciona perfectamente. Estoy muy contenta con todo el servicio y la atención que brinda el Sr. Jorge.', 'approved', '2025-04-08 13:06:00', '2025-04-08 13:07:30');

-- --------------------------------------------------------

--
-- Table structure for table `configurations`
--

CREATE TABLE `configurations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `config` text DEFAULT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurations`
--

INSERT INTO `configurations` (`id`, `config`, `value`, `created_at`, `updated_at`) VALUES
(1, 'config_app_name', 'awitazul by JORGE CARRASCO', '2025-01-24 11:58:37', '2025-02-06 17:08:12'),
(2, 'config_app_currency', 'INR', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(3, 'config_app_lang', 'en', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(4, 'config_app_logo', '', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(5, 'config_login_image', 'https://awitazul.com/configuration/1737749632e311783c45.jpg', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(6, 'config_app_favicon_icon', 'https://awitazul.com/configuration/17432024635bc83d3b71.jpg', '2025-01-24 11:58:37', '2025-03-28 18:54:23'),
(7, 'config_app_timestamp', 'America/New_York', '2025-01-24 11:58:37', '2025-01-30 06:41:00'),
(8, 'config_color_scheme_class', 'bg-primary', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(9, 'config_right_footer_1', 'NCC', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(10, 'config_right_footer_2', 'V.1.0.0', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(11, 'config_left_footer_1', 'All rights reserved', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(12, 'config_left_footer_2', '©', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(13, 'config_is_footer_fixed', NULL, '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(14, 'config_is_header_fixed', NULL, '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(15, 'config_is_sidebar_fixed', NULL, '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(16, 'config_is_checked_notification', NULL, '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(17, 'config_mail_mailer', 'smtp', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(18, 'config_mail_host', 'smtp.mailtrap.io', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(19, 'config_mail_port', '2525', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(20, 'config_mail_encryption', '63b0729bfa34df', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(21, 'config_mail_username', 'dbc68a55f74a49', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(22, 'config_mail_password', 'tls', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(23, 'config_mail_from', 'admin@codheunger.in', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(24, 'config_certificate_quality', NULL, '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(25, 'certificate_default_year', '2024', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(26, 'banner_sub_title', 'AWITAZUL', '2025-01-24 11:58:37', '2025-02-26 11:51:01'),
(27, 'banner_title', 'Creado por Jorge Carrasco', '2025-01-24 11:58:37', '2025-03-06 17:48:19'),
(28, 'banner_description', 'Los mejores sistemas de filtración y purificación de agua para su hogar', '2025-01-24 11:58:37', '2025-01-25 04:22:55'),
(29, 'footer_sub_title', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(30, 'footer_title', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(31, 'footer_description', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(32, 'facebook_link', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(33, 'twitter_link', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(34, 'linkedin_link', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(35, 'instagram_link', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(36, 'whatsapp_number', '19174420235', '2025-01-24 11:58:37', '2025-04-17 10:41:10'),
(37, 'login_sub_heading', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(38, 'login_heading', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(39, 'login_description', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(40, 'register_sub_heading', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(41, 'register_heading', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(42, 'register_description', '', '2025-01-24 11:58:37', '2025-01-25 01:43:52'),
(43, 'banner_sub_title_font_size', 'h1', '2025-01-25 01:43:52', '2025-02-26 12:07:05'),
(44, 'banner_sub_title_color', '#2327af', '2025-01-25 01:43:52', '2025-03-28 13:43:19'),
(45, 'banner_sub_title_bg_color', '#ffffff', '2025-01-25 01:43:52', '2025-03-27 21:10:05'),
(46, 'banner_sub_title_font_family', 'Image', '2025-01-25 01:43:52', '2025-04-01 12:51:26'),
(47, 'banner_title_font_size', 'h3', '2025-01-25 01:43:52', '2025-02-26 11:52:28'),
(48, 'banner_title_color', '#ffffff', '2025-01-25 01:43:52', '2025-03-28 13:43:19'),
(49, 'banner_title_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:07:05'),
(50, 'banner_description_font_size', 'h3', '2025-01-25 01:43:52', '2025-02-26 11:52:28'),
(51, 'banner_description_color', '#ffffff', '2025-01-25 01:43:52', '2025-03-28 13:43:19'),
(52, 'banner_description_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:07:05'),
(53, 'service_1_icon', 'fas fa-graduation-cap', '2025-01-25 01:43:52', '2025-01-29 21:43:46'),
(54, 'service_1_heading', 'Mas de 30 años de experiencia nos respaldan', '2025-01-25 01:43:52', '2025-01-29 21:36:16'),
(55, 'service_1_heading_font_size', 'h4', '2025-01-25 01:43:52', '2025-02-26 12:11:31'),
(56, 'service_1_heading_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(57, 'service_1_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(58, 'service_1_sub_heading', 'Conocemos el agua de la ciudad gota por gota', '2025-01-25 01:43:52', '2025-02-26 12:05:30'),
(59, 'service_1_sub_heading_font_size', 'h6', '2025-01-25 01:43:52', '2025-02-26 12:05:30'),
(60, 'service_1_sub_heading_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(61, 'service_1_sub_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(62, 'service_2_icon', 'fas fa-map', '2025-01-25 01:43:52', '2025-01-29 21:45:06'),
(63, 'service_2_heading', 'Contamos con filtros adecuados para las diferentes áreas de la ciudad', '2025-01-25 01:43:52', '2025-02-03 18:25:57'),
(64, 'service_2_heading_font_size', 'h4', '2025-01-25 01:43:52', '2025-02-26 12:11:31'),
(65, 'service_2_heading_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(66, 'service_2_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(67, 'service_2_sub_heading', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(68, 'service_2_sub_heading_font_size', 'h6', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(69, 'service_2_sub_heading_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(70, 'service_2_sub_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(71, 'service_3_icon', 'fas fa-flask', '2025-01-25 01:43:52', '2025-01-29 21:36:16'),
(72, 'service_3_heading', 'Análisis gratis del agua del grifo', '2025-01-25 01:43:52', '2025-02-25 12:10:18'),
(73, 'service_3_heading_font_size', 'h4', '2025-01-25 01:43:52', '2025-02-26 12:11:31'),
(74, 'service_3_heading_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(75, 'service_3_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(76, 'service_3_sub_heading', 'Has una cita y hacemos las pruebas al agua de tu hogar.', '2025-01-25 01:43:52', '2025-02-26 12:05:30'),
(77, 'service_3_sub_heading_font_size', 'h6', '2025-01-25 01:43:52', '2025-02-26 12:05:30'),
(78, 'service_3_sub_heading_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(79, 'service_3_sub_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(80, 'service_4_icon', 'fas fa-hands-helping', '2025-01-25 01:43:52', '2025-02-03 18:25:57'),
(81, 'service_4_heading', 'Atención personalizada', '2025-01-25 01:43:52', '2025-02-03 18:25:57'),
(82, 'service_4_heading_font_size', 'h4', '2025-01-25 01:43:52', '2025-02-26 12:11:31'),
(83, 'service_4_heading_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(84, 'service_4_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(85, 'service_4_sub_heading', 'Respondemos todas tus dudas respecto al agua de tu grifo', '2025-01-25 01:43:52', '2025-02-25 12:24:49'),
(86, 'service_4_sub_heading_font_size', 'h6', '2025-01-25 01:43:52', '2025-02-25 12:24:49'),
(87, 'service_4_sub_heading_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(88, 'service_4_sub_heading_color', '#ffffff', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(89, 'portfolio_title', 'Nuestros productos', '2025-01-25 01:43:52', '2025-02-03 18:40:29'),
(90, 'portfolio_title_font_size', 'h2', '2025-01-25 01:43:52', '2025-03-28 13:50:31'),
(91, 'portfolio_title_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-25 12:49:52'),
(92, 'portfolio_title_color', '#ffffff', '2025-01-25 01:43:52', '2025-03-28 14:08:38'),
(93, 'portfolio_desc', 'aseguran que el agua que consumes, tanto en bebidas como en preparación de alimentos, sea realmente limpia, pura y confiable.', '2025-01-25 01:43:52', '2025-03-28 13:50:31'),
(94, 'portfolio_desc_font_size', 'h3', '2025-01-25 01:43:52', '2025-03-28 13:50:31'),
(95, 'portfolio_desc_font_family', 'North Blue', '2025-01-25 01:43:52', '2025-02-26 12:09:53'),
(96, 'portfolio_desc_color', '#ffffff', '2025-01-25 01:43:52', '2025-03-28 14:08:38'),
(97, 'banner_2_sub_title', 'Nuestro equipo ha desarrollado este sistema para satifacer verdaderamente las necesidades de las personas cuando requieran agua dulce de altisima pureza y calidad,', '2025-01-25 01:43:52', '2025-03-24 13:06:01'),
(98, 'banner_2_sub_title_font_size', 'h5', '2025-01-25 01:43:52', '2025-03-24 13:14:22'),
(99, 'banner_2_sub_title_color', '#14e147', '2025-01-25 01:43:52', '2025-03-24 13:30:38'),
(100, 'banner_2_sub_title_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:59:36'),
(101, 'banner_2_title', 'Poseemos un elevado conocimiento, muchos años de experiencia, honradez y ética profesional. Por lo cual ofrecemos sistemas de filtración de agua, purificación de agua y repuestos con los más altos estándares de certificación que el mercado ofrece.', '2025-01-25 01:43:52', '2025-03-24 13:42:53'),
(102, 'banner_2_title_font_size', 'h5', '2025-01-25 01:43:52', '2025-03-24 13:14:22'),
(103, 'banner_2_title_color', '#14e147', '2025-01-25 01:43:52', '2025-03-24 13:30:38'),
(104, 'banner_2_title_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-03-24 13:13:19'),
(105, 'banner_2_description', 'Nuestra atención es personalizada. Para mayor información acerca de nuestros productos u otros contactenos. Att. Jorge Carrasco', '2025-01-25 01:43:52', '2025-03-24 13:51:48'),
(106, 'banner_2_description_font_size', 'h5', '2025-01-25 01:43:52', '2025-03-24 13:14:22'),
(107, 'banner_2_description_color', '#14e147', '2025-01-25 01:43:52', '2025-03-24 13:30:38'),
(108, 'banner_2_description_font_family', 'Helvetica', '2025-01-25 01:43:52', '2025-02-26 12:59:36'),
(109, 'home_meta_title', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(110, 'home_meta_keywords', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(111, 'home_meta_description', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(112, 'google_analytics_id', 'TGS5S59SW6', '2025-01-25 01:43:52', '2025-04-02 07:34:19'),
(113, 'config_company_name', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(114, 'config_company_address', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(115, 'banner_image', 'https://awitazul.com/configuration/17448965569ed3d4e479.jpg', '2025-01-25 01:43:52', '2025-04-17 09:29:16'),
(116, 'banner_2_image', 'https://awitazul.com/configuration/174059267440d102788f.jpg', '2025-01-25 01:43:52', '2025-02-26 12:57:55'),
(117, 'footer_sub_title_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(118, 'footer_sub_title_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(119, 'footer_sub_title_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(120, 'footer_title_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(121, 'footer_title_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(122, 'footer_title_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(123, 'footer_description_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(124, 'footer_description_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(125, 'footer_description_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(126, 'footer_text', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(127, 'google_plus_gmail', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(128, 'website_front_logo', 'https://awitazul.com/configuration/1738202272194d7bd3cb.jpg', '2025-01-25 01:43:52', '2025-01-29 20:57:52'),
(129, 'login_sub_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(130, 'login_sub_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(131, 'login_sub_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(132, 'login_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(133, 'login_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(134, 'login_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(135, 'login_description_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(136, 'login_description_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(137, 'login_description_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(138, 'login_page_side_image', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(139, 'register_sub_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(140, 'register_sub_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(141, 'register_sub_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(142, 'register_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(143, 'register_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(144, 'register_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(145, 'register_description_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(146, 'register_description_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(147, 'register_description_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(148, 'register_page_side_image', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(149, 'browse_food_sub_heading', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(150, 'browse_sub_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(151, 'browse_sub_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(152, 'browse_sub_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(153, 'browse_food_heading', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(154, 'browse_heading_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(155, 'browse_heading_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(156, 'browse_heading_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(157, 'browse_food_service_icon_1', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(158, 'browse_food_service_number_1', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(159, 'browse_food_service_name_1', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(160, 'browse_food_service_name_1_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(161, 'browse_food_service_name_1_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(162, 'browse_food_service_name_1_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(163, 'browse_food_service_icon_2', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(164, 'browse_food_service_number_2', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(165, 'browse_food_service_name_2', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(166, 'browse_food_service_name_2_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(167, 'browse_food_service_name_2_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(168, 'browse_food_service_name_2_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(169, 'browse_food_service_icon_3', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(170, 'browse_food_service_number_3', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(171, 'browse_food_service_name_3', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(172, 'browse_food_service_name_3_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(173, 'browse_food_service_name_3_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(174, 'browse_food_service_name_3_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(175, 'testimonial_background_image', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(176, 'footer_service_icon_1', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(177, 'footer_service_description_1', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(178, 'footer_service_description_1_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(179, 'footer_service_description_1_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(180, 'footer_service_description_1_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(181, 'footer_service_icon_2', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(182, 'footer_service_description_2', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(183, 'footer_service_description_2_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(184, 'footer_service_description_2_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(185, 'footer_service_description_2_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(186, 'footer_service_icon_3', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(187, 'footer_service_description_3', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(188, 'footer_service_description_3_font_size', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(189, 'footer_service_description_3_font_family', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(190, 'footer_service_description_3_color', '', '2025-01-25 01:43:52', '2025-01-25 01:43:52'),
(191, 'banner_button', 'Conoce nuestros productos', '2025-02-25 11:57:03', '2025-02-26 11:52:28'),
(192, 'banner_button_font_size', 'h6', '2025-02-25 11:57:03', '2025-02-26 11:52:28'),
(193, 'banner_button_color', '#ffffff', '2025-02-25 11:57:03', '2025-02-26 11:52:28'),
(194, 'banner_button_font_family', '', '2025-02-25 11:57:03', '2025-04-15 15:22:47'),
(195, 'banner_content_alignment_choose', 'end', '2025-02-25 11:57:03', '2025-02-25 12:04:48'),
(196, 'contact_email', 'asesoria@awitazul.com', '2025-02-25 11:57:03', '2025-03-24 13:03:00'),
(197, 'contact_phone_number', '+ 1 (917) 442 0235', '2025-02-25 11:57:03', '2025-05-30 00:52:13'),
(198, 'secondary_banner_image', 'https://awitazul.com/configuration/1744757968d2460a83ba.jpg', '2025-02-25 11:57:03', '2025-04-15 18:59:28'),
(199, 'banner_sub_title_position', 'text-center', '2025-02-26 11:49:46', '2025-03-28 13:32:10'),
(200, 'banner_sub_title_bg_color_apply', 'NO', '2025-02-26 11:49:46', '2025-03-28 13:40:49'),
(201, 'banner_title_position', 'text-center', '2025-02-26 11:49:46', '2025-03-28 13:32:10'),
(202, 'banner_position', 'text-center', '2025-02-28 08:45:08', '2025-03-28 13:32:10'),
(203, 'website_color', '#0339ad', '2025-02-28 08:45:08', '2025-03-05 18:44:37'),
(204, 'website_color_text', '#ffffff', '2025-02-28 08:45:08', '2025-02-28 08:49:55'),
(205, 'banner_button_position', 'justify-content: center', '2025-03-05 18:39:03', '2025-03-05 18:39:03'),
(206, 'menu_background_color', '#000bad', '2025-03-05 18:39:03', '2025-03-05 18:44:37'),
(207, 'menu_text_color', '#ffffff', '2025-03-05 18:39:03', '2025-03-27 21:10:05'),
(208, 'banner_button_link', 'https://www.awitazul.com/category/sistemas-de-filtracion-de-agua', '2025-03-06 17:48:19', '2025-04-01 12:58:12'),
(209, 'banner_en_sub_title', 'AWITAZUL', '2025-04-15 15:22:47', '2025-04-15 15:22:47'),
(210, 'banner_en_title', 'Powered by Jorge Carrasco', '2025-04-15 15:22:47', '2025-04-15 15:22:47'),
(211, 'banner_en_description', 'The best water filtration and purification systems for your home.', '2025-04-15 15:22:47', '2025-04-15 15:24:11'),
(212, 'banner_en_button', 'Get to know our products', '2025-04-15 15:22:47', '2025-04-15 15:24:11'),
(213, 'banner_image_tablet', 'https://awitazul.com/configuration/17448965566495e3dec7.jpg', '2025-04-15 15:22:47', '2025-04-17 09:29:16'),
(214, 'banner_image_mobile', 'https://awitazul.com/configuration/17449216892598580660.jpg', '2025-04-15 15:22:47', '2025-04-17 16:28:09'),
(215, 'service_1_en_heading', 'More than 30 years of experience support us', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(216, 'service_1_en_sub_heading', 'We know the city\'s water drop by drop', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(217, 'service_2_en_heading', 'We have wter filters suitable for the different city\'s areas', '2025-04-15 15:25:59', '2025-04-15 15:37:13'),
(218, 'service_2_en_sub_heading', '', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(219, 'service_3_en_heading', 'Free tap water analysis', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(220, 'service_3_en_sub_heading', 'Make an appointment and we\'ll test your home\'s water.', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(221, 'service_4_en_heading', 'Personalized attention', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(222, 'service_4_en_sub_heading', 'We answer all your questions about your tap water', '2025-04-15 15:25:59', '2025-04-15 15:25:59'),
(223, 'portfolio_en_title', 'Our products', '2025-04-18 14:20:58', '2025-04-18 14:20:58'),
(224, 'portfolio_en_desc', 'ensure that the water that you consume in beverages, food preparation and more is truly clean, pure, and reliable.', '2025-04-18 14:20:58', '2025-04-18 14:26:48');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(191) DEFAULT NULL,
  `last_name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `subject` varchar(191) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `first_name`, `last_name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(2, 'Cassidy', 'Bentley', 'nahic@mailinator.com', 'Accusamus sed quia a', 'Optio esse ratione', '2025-05-26 23:45:39', '2025-05-26 23:45:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2013_02_27_094351_create_roles_table', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2021_04_03_201136_add_profile_pic_to_users_table', 1),
(6, '2021_04_28_163357_create_configurations_table', 1),
(7, '2021_05_17_123115_create_timezones_table', 1),
(8, '2021_08_21_145456_add_slug_to_roles_table', 1),
(9, '2022_05_10_152234_add_otp_field_to_users_table', 1),
(10, '2022_05_10_163412_add_phone_number_to_users', 1),
(11, '2022_05_10_163947_alter_users_table_make_password_nullable', 1),
(12, '2022_05_16_175635_alter_roles_table_make_priority_nullable_name_unique', 1),
(13, '2022_09_02_103652_remove_email_unique_to_users_table', 1),
(14, '2024_10_29_111838_create_jobs_table', 1),
(15, '2024_11_25_151844_create_categories_table', 1),
(16, '2024_11_25_171548_create_products_table', 1),
(17, '2024_11_25_172033_create_product_galleries_table', 1),
(18, '2025_01_10_135845_create_blogs_table', 2),
(19, '2025_01_10_140227_create_blog_categories_table', 2),
(20, '2025_01_10_140453_create_blog_blog_category_table', 2),
(21, '2025_01_10_141016_create_blog_comments_table', 2),
(22, '2025_01_10_141405_create_blog_seos_table', 2),
(23, '2024_12_12_175502_create_testimonials_table', 3),
(24, '2025_03_05_120713_add_is_featured_to_products_table', 4),
(25, '2025_03_05_151852_create_comments_table', 4),
(26, '2025_03_06_170355_create_contact_us_table', 5),
(27, '2025_03_21_151909_add_add_visible_priority_no_to_products_table', 6),
(28, '2025_03_21_183428_add_add_visible_priority_no_to_categories_table', 6),
(29, '2025_03_22_121018_add_slug_to_categories_table', 7),
(30, '2025_04_09_082248_add_english_fields_to_products_table', 8),
(31, '2025_04_10_061342_add_english_fields_to_categories_table', 8),
(32, '2025_04_10_074019_add_english_fileds_to_blogs_table', 8),
(33, '2025_04_10_074420_add_english_fileds_to_blog_seos_table', 8),
(34, '2025_04_10_075119_add_english_fileds_to_blog_categories_table', 8),
(35, '2025_04_10_095632_add_english_fileds_to_testimonials_table', 8),
(38, '2025_05_21_051359_create_quizzes_table', 9),
(39, '2025_06_25_084605_create_products_quality_quiz_table', 10),
(41, '2025_06_25_094316_create_product_rating_averages_table', 11);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visible_priority_no` int(11) NOT NULL DEFAULT 0,
  `title` varchar(191) DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(191) DEFAULT NULL,
  `in_stock` enum('0','1') NOT NULL DEFAULT '1' COMMENT '0 = Not Available, 1 = Available',
  `is_featured` enum('0','1') NOT NULL DEFAULT '1' COMMENT '0 = Not Featured, 1 = Featured',
  `sku` varchar(191) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `regular_price` decimal(10,2) DEFAULT NULL,
  `tax_rate` decimal(5,2) DEFAULT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `price_includes_taxes` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0 = No, 1 = Yes',
  `thumbnail` varchar(191) DEFAULT NULL,
  `video` varchar(191) DEFAULT NULL,
  `pdf_file` varchar(191) DEFAULT NULL,
  `meta_title` varchar(191) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(191) DEFAULT NULL,
  `en_title` varchar(191) DEFAULT NULL,
  `en_slug` varchar(191) DEFAULT NULL,
  `en_description` text DEFAULT NULL,
  `en_short_description` varchar(191) DEFAULT NULL,
  `en_pdf_file` varchar(191) DEFAULT NULL,
  `en_video` varchar(191) DEFAULT NULL,
  `en_meta_title` varchar(191) DEFAULT NULL,
  `en_meta_description` text DEFAULT NULL,
  `en_meta_keywords` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `visible_priority_no`, `title`, `slug`, `description`, `short_description`, `in_stock`, `is_featured`, `sku`, `category_id`, `regular_price`, `tax_rate`, `discount_price`, `price_includes_taxes`, `thumbnail`, `video`, `pdf_file`, `meta_title`, `meta_description`, `meta_keywords`, `en_title`, `en_slug`, `en_description`, `en_short_description`, `en_pdf_file`, `en_video`, `en_meta_title`, `en_meta_description`, `en_meta_keywords`, `created_at`, `updated_at`) VALUES
(1, 4, 'Cartucho de 6.2\" alto x 5.0\" diámetro x 1/4\". Standard 53', 'cartucho-de-62-alto-x-50-diametro-x-14-standard-53', '<p>CARACTERISTICAS DEL CARTUCHO:</p><p><br></p><p>Certificado por IAPMO R&amp;T según NSF/ANSI Standrd 42 para la reducción de cloramina, sabor y olor a cloro y partículas de clase I; NSF/ANSI Standar 53 para la reducción de plomo, quistes, COV, MTBE y turbidez; Norma NSF/ANSI 372 para el cumplimiento de productos sin plomo en virtud de la Ley de Agua Potable Segura de los EE. UU. cuando se utiliza en los sistemas CT-45E o UC-45E.</p><p><br></p><p>Familias como la suya se preocupan cada vez más por la calidad del agua que beben y tienen buenas razones para hacerlo. Además, los químicos que se utilizan para limpiarlas y sus subproductos, como el cloro, el dióxido de cloro, el ozono por mencionar algunos, pueden llegar a tener también efectos adversos en la salud.&nbsp;</p><p><br></p><p>Si tiene alguna duda sobre la calidad del agua del grifo en su casa, llámenos y realizaremos un análisis del agua de su casa, incluyendo pruebas colorimétricas y TDS sin costo alguno.</p>', 'Cartucho para filtro sobre el fregadero. Standard 53.', '1', '1', 'Ea exercitationem perferendis alias amet non suscipit sequi impedit et.', 3, 4444444.00, 999.99, 4444444.00, '0', 'https://awitazul.com/product-thumbnails/1739234800168b18d54e.jpg', NULL, NULL, 'Cartucho de carbón activado standard 53up Supervisor', 'Cartucho de carboón activado standard 53 para filtros sobre el fregadero', 'Cartuchos de carbon activado, cartuchos para filtro sobre el fregadero, cartucho de carbón activdo para sistemas de filtración de agua,', 'Cartridge 6.2\" high x 5.0 diameter x 1/4\" Standard 53', 'cartridge-62-high-x-50-diameter-x-14-standard-53', '<p>CARTRIDGE FEATURES:</p><p><br></p><p>Certified by IAPMO R&amp;T to NSF/ANSI Standard 42 for the reduction of chloramine, chlorine taste and odor, and Class I particulate matter; NSF/ANSI Standard 53 for the reduction of lead, cysts, VOCs, MTBE, and turbidity; and NSF/ANSI Standard 372 for lead-free compliance under the U.S. Safe Drinking Water Act when used in CT-45E or UC-45E systems.</p><p><br></p><p>Families like yours are increasingly concerned about the quality of their drinking water, and for good reason. Furthermore, the chemicals used to clean water and their byproducts, such as chlorine, chlorine dioxide, and ozone, to name a few, can also have adverse health effects. </p><p><br></p><p><strong>If you have any questions about the quality of your tap water, call us and we\'ll perform a free water analysis, including colorimetric and TDS testing.</strong></p>', 'Over-the-sink filter cartridge.', NULL, NULL, 'Activated carbon cartridge Standard 53', 'Activated carbon cartridge standard 53 for counter top water system filtration', 'activated carbon cartridge, cartridge for water filtration system,', '2025-01-24 13:37:33', '2025-04-15 15:17:02'),
(2, 8, 'Manguera y válvula de reemplazo.', 'manguera-y-valvula-de-reemplazo', '<p>Válvula desviadora de agua que envía el agua de un faucet estándar a un sistema de filtración sobre el fregadero.</p><p>Permite la filtración del agua en el sistema y al mismo tiempo el uso normal de la llave del fregadero.</p><p><br></p><p>Características:</p><p>Conexión a un cabezal de grifo con rosca macho.</p><p>Con un sistema de jale o de abierto/cerrrado.</p><p>Normalmente incluye una manguera de 36 pulgadas.</p><p>Fácil de instalar, no requiere herramientas.</p>', 'Manguera y válvula para reemplazo en sistemas de filtración sobre el fregadero', '1', '1', 'Sit cum numquam fugiat ad.', 4, 45.00, 423.00, 391.00, '0', 'https://awitazul.com/product-thumbnails/17392349409d58a7675b.jpg', NULL, NULL, 'Válvula y manguera para el filtro sobre el fregaderoProduct Accountability Agent', 'Válvula y manguera para filtro sobre el fregadero', 'repuestos filtro de agua, válvula para filtro de agua,', 'Replacement hose and valve.', 'replacement-hose-and-valve', '<p>Water diverter valve that directs water from a standard faucet to an over-the-sink filtration system.</p><p><br></p><p>Allows for water filtration in the system while still allowing normal use of the sink faucet.</p><p><br></p><p>Features:</p><p>Connects to a male-threaded faucet head.</p><p>With a pull-down or on/off system.</p><p>Typically includes a 36-inch hose.</p><p>Easy to install, no tools required.</p>', 'Hose and valve for replacement in over-the-sink filtration systems', NULL, NULL, 'Replacement hose and valve.', 'Hose and valve for replacement in over-the-sink filtration systems', 'valve replacement, hose and valve replacement, over counter water filter replacements', '2025-01-24 14:22:26', '2025-04-15 18:11:43'),
(3, 3, 'Filtro sobre el fregadero para uso doméstico.', 'filtro-sobre-el-fregadero-para-uso-domestico', '<p>Está construido con los mas altos estándares de calidad, aprobado por NSF y EPA. Esto asegura que tenga agua fresca, limpia y cristalina, libre de contaminantes nocivos para la salud de nuestra familia.&nbsp;</p><p>Cuenta con un moderno sistema de monitoreo para el control de calidad que le permite mantener su sistema de filtración en optimas condiciones mientras esta trabajando.&nbsp;</p><p>El filtro trabaja al pasar agua del grifo entra por la parte inferior del filtro y debido a la presión del agua, atraviesa el cartucho de carbón activado. El agua que sale del cartucho es agua limpia que ya no tiene contaminantes, materia orgánica ni sustancias que pongan en riesgo nuestra salud. Esta agua sigue su camino hacia el cuello del filtro y activa el sensor de monitoreo que es el que nos va a indicar cuando es tiempo de cambiar el cartucho.</p><p>El cartucho está certificado por IAPMO R&amp;T según NSF/ANSI Standrd 42 para la reducción de cloramina, sabor y olor a cloro y partículas de clase I; NSF/ANSI Standar 53 para la reducción de plomo, quistes, COV, MTBE y turbidez; Norma NSF/ANSI 372 para el cumplimiento de productos sin plomo en virtud de la Ley de Agua Potable Segura de los EE. UU. cuando se utiliza en los sistemas CT-45E o UC-45E. Número de aprobación EPA Est. 63018-NV-001</p><p><br></p>', 'Super sistema de filtración de agua. Ideal para tener agua limpia para beber y cocinar.', '1', '1', 'Nulla laboriosam tempore eum facilis repellat in at ullam.', 2, 1500.00, 393.00, 481.00, '0', 'https://awitazul.com/product-thumbnails/17412234449c69854920.png', 'https://awitazul.com/product-videos/174474357348bee1df32.mp4', 'https://awitazul.com/product-pdfs/1743724921064e4d43ab.pdf', 'Sistema de filtración de agua sobre el fregadero', 'Sistema de filtración de agua sobre el fregadero para uso doméstico.', 'sistema de filtración de agua, filtro para agua, filtro para agua sobre el fregaderoores provident molestiae', 'Counter top water filtration system. For domestic use.', 'counter-top-water-filtration-system-for-domestic-use', '<p>It is built to the highest quality standards, approved by NSF and EPA. This ensures fresh, clean, and crystal-clear water, free of contaminants harmful to your family\'s health.</p><p><br></p><p>It features a modern monitoring system for quality control that allows you to keep your filtration system in optimal condition while it\'s working.</p><p><br></p><p>The filter works by passing tap water through the bottom of the filter and, due to water pressure, passes through the activated carbon cartridge. The water exiting the cartridge is clean water that no longer contains contaminants, organic matter, or substances that pose a risk to our health. This water continues its path to the neck of the filter and activates the monitoring sensor, which will indicate when it\'s time to change the cartridge.</p><p><br></p><p>The cartridge is certified by IAPMO R&amp;T according to NSF/ANSI Standard 42 for the reduction of chloramine, chlorine taste and odor, and Class I particulate matter; NSF/ANSI Standard 53 for the reduction of lead, cysts, VOCs, MTBE, and turbidity; NSF/ANSI Standard 372 for lead-free product compliance under the U.S. Safe Drinking Water Act when used in CT-45E or UC-45E systems. EPA Approval Number Est. 63018-NV-001</p>', 'Super water filtration system. Ideal for clean water for drinking and cooking.', NULL, 'https://awitazul.com/product-videos/174474357353a47d149b.mp4', 'Counter top water filtration system', 'Counter top water filtration system for clean and safety water.', 'water filtration system, water filtration, counter top water filtration system', '2025-01-24 14:24:00', '2025-04-15 14:59:33'),
(4, 5, 'Sistema de ultrafiltración con 5 etapas.', 'sistema-de-ultrafiltracion-con-5-etapas', '<p>Nuestro Sistema de ultrafiltración combina estratégicamente las más modernas tecnologias para ultrafiltración y es ideal para la reducción de corilios, metales pesados, gases, bacterias, virus, microorganismos y muchos elementos nocivos para el cuerpo humano presentes en el agua de nuestros tiempos.&nbsp;</p><p>La Ultrafiltración es un proceso de filtración por membrana similar a la osmosis inversa, que utiliza la presión hidrostática para forzar al agua a través de una membrana semipermeable. El tamaño de poro de la membrana de ultrafiltración es normalmente de 103 a 106 Daltones. La ultrafiltración actúa entonces como una barrera de presión para sólidos suspendidos, bacterias, viruses, endotoxinas y otros patógenos por lo que produce agua con una MUY ALTA PUREZA</p><p><br></p><p>Cuenta con 5 etapas de filtración:</p><p>1. PREFILTRACION.- Máxima reducción de sedimentación realizada por el cartucho de polipropileno de 5 micrones, para extraer materiales en suspensión como: sedimentos, insectos, fibras de asbesto y óxidos. Cartucho certificado por NSF/ANSI Standar 42 para requerimiento de material y NSF/ANSI 372&nbsp;</p><p>2. FILTRACION. Bloque de carbón de 5 micrones. Para reducción de Cloro y bioproductos como cloramina, THM, THC. Certificado por NSF Internacional para ANSI/NSF Standar 42. Solamente para requerimiento de materiales.&nbsp;</p><p>3. FILTRACION. Cartucho de carbón de fibra de Coco de 5 micrones. Para reducción adicional de Cloro y materia orgánica. Certificado por NSF Internacional para ANSI/NSF Standar 42. Solamente para requerimiento de materiales.</p><p>4. ULTRAFILTRACION POR MEMBRANA. Membranas de ósmosis inversa de 50 GDP. Compuestas de película delgada (TFC) de alto rechazo a un 99% de impurezas tales como Plomo, Hierro, Cobre, Magnesio, Sodio, bacterias y virus de hasta 0,0001 micrones. Con alta resistencia al pH. Certificado por NSF/ANSI Standard 58.</p><p>5. POST FILTRACION. Esta última etapa le entrega el agua libre de contaminantes y con un excelente sabor, como el AGUA DE LLUVIA. Tenemos diferentes opciones para esta etapa: mineralizador y alcalino.</p><p><br></p><p>Elimina:</p><p>Metales pesados</p><p>Químicos como PFAs</p><p>Cloro y desinfectantes&nbsp;</p><p>Plomo</p><p>Oxidos&nbsp;</p><p>Algas</p><p>Microorganismos, esporas, quistes y bacterias</p><p><br></p><p>Algunas de sus multiples ventajas son:</p><p>Mayor protección a nuestro organimo.</p><p>Cuidado real de nuestra familia.</p><p>Ahorro.</p><p>Control de la calidad del agua que bebemos.</p><p>Entre mucho mas.</p><h1><br></h1><p><br></p><p><br></p>', 'Nuestro Sistema de ultrafiltración combina estratégicamente las más modernas tecnologias para ultrafiltración y es ideal para la reducción de metales pesados, gases, bacterias, virus y más', '1', '1', NULL, 6, 55555.00, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/173923606911c5968482.jpg', NULL, 'https://awitazul.com/product-pdfs/17437247423c1df2d244.pdf', 'Sistema de ultrafiltración', 'Sistema de ultrafitación de agua con 5 etapas de purificación. Para uso doméstico.', 'purificación de agua, ultrafiltración, agua purificada', '5-stage ultrafiltration system.', '5-stage-ultrafiltration-system', '<p>Our ultrafiltration system strategically combines the most modern ultrafiltration technologies and is ideal for reducing chlorine, heavy metals, gases, bacteria, viruses, microorganisms, and many other harmful elements present in today\'s water.</p><p><br></p><p>Ultrafiltration is a membrane filtration process similar to reverse osmosis, which uses hydrostatic pressure to force water through a semi-permeable membrane. The pore size of the ultrafiltration membrane is typically 103 to 106 Daltons. Ultrafiltration then acts as a pressure barrier for suspended solids, bacteria, viruses, endotoxins, and other pathogens, producing water with VERY HIGH PURITY.</p><p><br></p><p>It has 5 filtration stages:</p><p><br></p><p>1. PREFILTRATION - Maximum sedimentation reduction achieved by the 5-micron polypropylene cartridge to extract suspended materials such as sediment, insects, asbestos fibers, and oxides. NSF/ANSI Standard 42 and NSF/ANSI 372 certified cartridges.</p><p><br></p><p>2. FILTRATION. 5 micron carbon block. For the reduction of chlorine and bioproducts such as chloramine, THM, and THC. Certified by NSF International to ANSI/NSF Standard 42. For material requirements only.</p><p><br></p><p>3. FILTRATION. 5 micron coconut fiber carbon cartridge. For additional reduction of chlorine and organic matter. Certified by NSF International to ANSI/NSF Standard 42. For material requirements only.</p><p><br></p><p>4. MEMBRANE ULTRAFILTRATION. 50 GDP reverse osmosis membranes. Thin film composites (TFC) with a high rejection rate of 99% of impurities such as lead, iron, copper, magnesium, sodium, bacteria, and viruses down to 0.0001 microns. High pH resistance. Certified by NSF/ANSI Standard 58.</p><p><br></p><p>5. POST FILTRATION. This final stage delivers water free of contaminants and with an excellent taste, just like rainwater. We have different options for this stage: mineralizer and alkaline.</p><p><br></p><p>Removes:</p><p>Heavy metals</p><p>Chemicals such as PFAs</p><p>Chlorine and disinfectants</p><p>Lead</p><p>Oxides</p><p>Algae</p><p>Microorganisms, spores, cysts, and bacteria</p><p><br></p><p>Some of its many advantages are:</p><p>Greater protection for our bodies.</p><p>True care for our families.</p><p>Savings.</p><p>Control of the quality of the water we drink.</p>', 'Our Ultrafiltration System strategically combines the most modern technologies for ultrafiltration and is ideal for the reduction of heavy metals, gases, bacteria, viruses and more.', NULL, NULL, 'Ultrafiltration water system', 'Ultrafiltration water systema for domestic use', 'water filter, ultrafiltration water system, best water filter', '2025-01-25 04:25:24', '2025-04-15 15:20:18'),
(5, 10, 'Filtro de ducha', 'filtro-de-ducha', '<p>Disfruta de tu baño diario con agua limpia que mantiene hermoso y sano tu cabello, ya que todas las impurezas se quedan en el filtro. </p><p><br></p><p>Las 6 diferentes salidas del agua te perminten consentirte con un delicioso masaje, o un estimulante chorro. </p>', 'Filtro para ducha con cabeza de 6 velocidades', '1', '1', NULL, 2, 50.00, NULL, 50.00, '0', 'https://awitazul.com/product-thumbnails/1739235122d8c4827225.jpg', 'https://awitazul.com/product-videos/1738277495064d717252.mp4', 'https://awitazul.com/product-pdfs/17437474216488df36f7.pdf', 'Filtro de ducha con cabeza de 6 velocidades', 'Filtro de ducha con cabeza de 6 velocidades', 'filtro du ducha, filtro para ducha, filtro de agua para ducha', 'Shower filter', 'shower-filter', '<p>Enjoy your daily bath with clean water that keeps your hair beautiful and healthy, as all impurities are filtered away.</p><p><br></p><p>The 6 different water outlets allow you to pamper yourself with a delicious massage or a stimulating jet.</p>', 'Shower filter with 6-speed head', NULL, NULL, 'Shower filter with 6-speed head', 'Shower filter with 6-speed head', 'shower filter, shower filter with 6-speed head', '2025-01-30 17:51:35', '2025-04-15 18:21:35'),
(6, 2, 'Cartucho de carbón activado de 6.2\" x 5\". Standard 53.', 'cartucho-de-carbon-activado-de-62-x-5-standard-53', '<p>Características del cartucho:</p><p>Certificado por IAPMO R&amp;T según NSF/ANSI Standar 42 para la reducción de cloramina, sabor y olor a cloro y partículas de clase I; NSF/ANSI Standar 53 para la reducción de plomo, quistes, COV, MTBE y turbidez; Norma NSF/ANSI 372 para el cumplimiento de productos sin plomo en virtud de la Ley de Agua Potable Segura de los EE. UU. cuando se utiliza en los sistemas CT-45E o UC-45E.</p><p>Familias como la suya se preocupan cada vez más por la calidad del agua que beben y tienen buenas razones para hacerlo. Además, los químicos que se utilizan para limpiarlas y sus subproductos, como el cloro, el dióxido de cloro, el ozono por mencionar algunos, pueden llegar a tener también efectos adversos en la salud.&nbsp;</p><p><strong>Si tiene alguna duda sobre la calidad del agua del grifo en su casa</strong>, <strong>llámenos y realizaremos un análisis del agua </strong>de su casa, incluyendo pruebas colorimétricas y TDS <strong>sin costo alguno.</strong></p>', 'Cartucho de carbon activado Standard 53 por NSF/ANSI.', '1', '1', NULL, 3, 120.00, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/173931084662c4c451b5.jpg', NULL, NULL, 'Cartucho de carbón activado Standard 53', 'Cartucho de carbón activado Standard 53 para filtro debajo del fregadero', 'cartucho, cartucho para filtro de agua, cartucho para sistemas de filtración', 'Activated Carbon Cartridge 6.2\" x 5\". Standard 53.', 'activated-carbon-cartridge-62-x-5-standard-53', '<p>Cartridge Features:</p><p><br></p><p>Certified by IAPMO R&amp;T to NSF/ANSI Standard 42 for the reduction of chloramine, chlorine taste and odor, and Class I particulate matter; NSF/ANSI Standard 53 for the reduction of lead, cysts, VOCs, MTBE, and turbidity; and NSF/ANSI Standard 372 for lead-free compliance under the U.S. Safe Drinking Water Act when used in CT-45E or UC-45E systems.</p><p><br></p><p>Families like yours are increasingly concerned about the quality of their drinking water, and for good reason. Furthermore, the chemicals used to clean water and their byproducts, such as chlorine, chlorine dioxide, and ozone, to name a few, can also have adverse health effects. If you have any questions about the quality of your tap water, call us and we\'ll perform a free water analysis, including colorimetric and TDS testing.</p>', 'Activated carbon cartridge Standard 53 by NSF/ANSI.', NULL, NULL, 'Activated Carbon Cartridge Standard 53', 'Activated Carbon Cartridge Standard 53 for under count water filter system', 'cartridge, activated carbon cartridge, water system replacement cartridge,', '2025-02-06 17:02:11', '2025-04-15 14:31:17'),
(7, 6, 'Cartucho de sedimentación 5 micrones nominal', 'cartucho-de-sedimentacion-5-micrones-nominal', '<p>Cartucho de 2.5\" de diametro y poro de 5 micrones.</p><p>Este cartucho es una opción excelente para la pre-filtracion en diferentes sistemas. Principalmente se utiliza para la pre-filtracion de sistemas de osmosis inversa y la post-filtración cuando se ha utilizado un filtro de carbón activado.</p><p>Este cartucho posee un diseño que le permite un filtracion profunda en multiples capas. Utilizando una tecnologia de avanzada se crean 4 capas separadas de filtración a nivel micron. El diseño permite que la capa externa atrape las partículas más grandes, resultando en una presión mucho menor de goteo comparada con los filtros convencionales y atrapando diversos tamanos de particulas capa por capa.</p><p>Características y beneficios:</p><p>Certificado por NSF standard 42,</p><p>Materiales aprovados por la FDA,</p><p>100% polipropileno de alta pureza, libre de surfactantes, aglutinantes y adhesivos,</p><p>Alta resistencia química,</p><p>Cuatro capas, flujo de afuera hacia adentro y clasificación en micrones paso a paso que retienen efectivamente particulas y extienden la vida del filtro con una presión de goteo mucho menor.</p><p><br></p><p>Temperatura maxima de operación 145 °F (°63C).</p><p>Máxima presión de goteo: 69°F (20°C) 46.4 PSI (3.2 kg/cm2).</p><p>Rango de temperatura: 40°F to 145°F (4.4 a 62.8°C).</p><p>Caída de presión reemplazable recomendada: 21.75 PSI (1.5kg/cm2).</p><p>Flujo máximo: 2-8 GPM (Dependiendo de la clasificación de micrones).</p><p><br></p>', 'Cartucho de sedimentacion profunda de polipropileno. Probado y certificado por NF internacional para ANSI/NSF Standard 42 para requerimiento de materiales.', '1', '1', NULL, 3, 12.00, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/1739236159ae8d30943f.jpg', NULL, NULL, 'Cartucho de sedimentación', 'Cartucho de sedimentación de 5 micrones', 'cartucho de sedimentación, sedimentación, cartucho de 5 micrones, cartucho para sedimentación', 'Sedimentation cartridge 5 micras nominal', 'sedimentation-cartridge-5-micras-nominal', '<p>2.5\" diameter cartridge with a 5 micron pore size.</p><p><br></p><p>This cartridge is an excellent choice for pre-filtration in various systems. It is primarily used for pre-filtration in reverse osmosis systems and post-filtration when an activated carbon filter has been used.</p><p><br></p><p>This cartridge features a design that allows for deep, multi-layer filtration. Using advanced technology, four separate layers of micron-level filtration are created. The design allows the outer layer to trap the largest particles, resulting in much lower drip pressure compared to conventional filters and trapping various particle sizes layer by layer.</p><p><br></p><p>Features and Benefits:</p><p>NSF Standard 42 certified.</p><p>FDA approved materials.</p><p>100% high-purity polypropylene, free of surfactants, binders, and adhesives.</p><p>High chemical resistance.</p><p>Four layers, outside-in flow, and step-by-step micron classification .They effectively retain particles and extend filter life with a much lower drip pressure.</p><p><br></p><p>Maximum operating temperature: 145°F (63°C).</p><p>Maximum drip pressure: 69°F (20°C) 46.4 PSI (3.2 kg/cm2).</p><p>Temperature range: 40°F to 145°F (4.4 to 62.8°C).</p><p>Recommended replaceable pressure drop: 21.75 PSI (1.5 kg/cm2).</p><p>Maximum flow: 2-8 GPM (depending on micron rating).</p>', 'Polypropylene deep settling cartridge. Tested and certified by NF International to ANSI/NSF Standard 42 for material requirements.', NULL, NULL, 'Sedimentation cartridge', 'Sedimentation cartridge 5 micras', 'sedimentation cartridge, cartridge for sediments', '2025-02-06 17:03:16', '2025-04-15 18:05:43'),
(8, 7, 'Cartucho de carbón activado de 5 micrones. Stardar NSF 42.', 'cartucho-de-carbon-activado-de-5-micrones-stardar-nsf-42', '<p>Cartucho fabricado con carbón de fibra de coco de alta pureza. Provee un excelente valor de costo/desempeño.</p><p>Gran capacidad de retención de suciedad y gran reducción de partículas finas de carbón.</p><p>Estos cartuchos son excelentes para reemplazar los cartuchos de GAC (carbón activado granular) y PAC (carbón activado en polvo) en aquellos sistemas en donde se requiera de una alta reducción de cloro. Son ideales para puntos de uso y para ósmosis inversa.</p><p><br></p><p>Materiales:</p><p>Carbón: carbón activado de fibra de coco.</p><p>Malla: polipropileno.</p><p>Extremos: polipropileno.</p><p>Empaques: neopreno.</p><p>Envoltura exterior: polipropileno.</p><p><br></p><p>Datos de operación:</p><p>Presión de operación máxima: 250 SPI</p><p>Presión diferencial máxima: 100 PSID</p><p>Presión de colapso: 200 PSID</p><p>Rango de temperatura: 40 °F a 180 °F (4.4 °C a 82.2 °C)</p>', 'Cartucho de carbón activado de fibra de coco con 5 micrones de apertura de poro. Probado y certificado por NSF Internacional para ANSI/SNF Standard 42 para requerimiento de materiales', '1', '1', NULL, 3, 52.00, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/17392361759b7ca62a2c.jpg', NULL, NULL, 'Cartucho de carbón activado de fibra de coco', 'Cartucho de carbon activado de fibra de coco de 5 micrometros', 'cartucho de filtración, cartucho de fibra de coco, cartucho de carbon activado, cartucho de carbon activado de fibra de coco', '5 micron activated carbon cartridge. NSF Standard 42.', '5-micron-activated-carbon-cartridge-nsf-standard-42', '<p>Cartridge made with high-purity coconut fiber carbon. Provides excellent cost/performance ratio.</p><p><br></p><p>High dirt-holding capacity and significant reduction of fine carbon particles.</p><p><br></p><p>These cartridges are excellent for replacing GAC (granular activated carbon) and PAC (powdered activated carbon) cartridges in systems requiring high chlorine reduction. They are ideal for point-of-use and reverse osmosis systems.</p><p><br></p><p>Materials:</p><p><br></p><p>Carbon: coconut fiber activated carbon.</p><p>Mesh: polypropylene.</p><p>Ends: polypropylene.</p><p>Gaskets: neoprene.</p><p>Outer wrap: polypropylene.</p><p><br></p><p>Operating Data:</p><p>Maximum Operating Pressure: 250 SPI</p><p>Maximum Differential Pressure: 100 PSID</p><p>Collapse Pressure: 200 PSID</p><p>Temperature Range: 40°F to 180°F (4.4°C to 82.2°C)</p>', 'Coconut fiber activated carbon cartridge with a 5-micron pore size. Tested and certified by NSF International to ANSI/SNF Standard 42 for material requirements.', NULL, NULL, 'Activated carbon cartridge', '5 micron activated carbon cartridge', 'coconut shell cartridge, water filter cartridge,', '2025-02-06 17:04:17', '2025-04-15 18:09:00'),
(9, 9, 'Válvula para filtro sobre el fregadero', 'valvula-para-filtro-sobre-el-fregadero', '<p>Válvula de acero inoxidable para manguera de 1/4\"</p>', 'Válvula de reemplazo para la salida de la pluma', '1', '1', NULL, 4, 40.00, NULL, 40.00, '0', 'https://awitazul.com/product-thumbnails/173983963782f0d94921.jpg', NULL, NULL, 'Válvula divergente para filtro sobre el fregadero', 'Válvula para conexión de filtro sobre el fregadero', 'válvula para filtro, válvula divergente,', 'Valve for filter over the sink', 'valve-for-filter-over-the-sink', '<p>Stainless steel valve for 1/4\" hose.</p>', 'Replacement valve for boom outlet', NULL, NULL, 'valve for water filter', 'Valve to connect water filters to the sink', 'valve, replacement valve,', '2025-02-17 19:47:17', '2025-04-15 18:14:26'),
(10, 12, 'Llave para cambio de cartuchos', 'llave-para-cambio-de-cartuchos', '<p>Llave que facilita la apertura de los housings y hace que el cambio de cartucho sea mas fácil y rápido.</p>', 'Llave para carcasa del filtro comercial HF5.', '1', '1', NULL, 4, 25.00, NULL, 25.00, '0', 'https://awitazul.com/product-thumbnails/1741219291fdd76c769d.png', NULL, NULL, 'llave para housing', 'Llave para abrir housing de filtros de agua', 'llave para abrir housing, llave para abrir filtros de agua', 'Key for changing cartridges', 'key-for-changing-cartridges', '<p>Key that facilitates opening the housings and makes cartridge changes quicker and easier.</p>', 'HF5 Commercial Filter Housing Wrench.', NULL, NULL, 'Key for changing cartidges of water filters', 'Key for changing cartidges of water filters', 'Key for changing cartidges of water filters', '2025-02-17 19:49:45', '2025-04-15 18:26:10'),
(11, 1, 'Filtro debajo del fregadero UC45', 'filtro-debajo-del-fregadero-uc45', '<p>La purificación del agua potable se logra con la innovadora tecnología MicroTrapp™. Esta tecnología permite que el sistema sea probado y certificado por la NSF (National Sanitary Institution USA) en su rendimiento de acuerdo con los estándares ANSI/Norma NSF 42 Clase I en cuanto a retención de cloro, eliminación de sólidos en suspensión y desaparición de olores y sabores desagradables, así como ANSI/Norma NSF 53 sobre retención de contaminantes industriales orgánicos, pesticidas, pesticidas, herbicidas, subproductos de cloración (THM\' s), MTBE, turbidez, plomo, microorganismos como Cryptosporidium y Giardia, etc.</p><p>El proceso de filtración es el siguiente: El agua del grifo entra por la parte superior del filtro. Ya en el filtro el agua, debido a la presión con la que viaja, atraviesa el cartucho de carbón activado. El agua que sale del cartucho es agua limpia que ya no tiene contaminantes, materia orgánica ni sustancias que pongan en riesgo nuestra salud. Esta agua sigue su camino hacia la pluma que se encuentra instalada sobre el fregadero, activando el sensor de monitoreo que es el que nos va a indicar cuando es tiempo de cambiar el cartucho.</p><p>El cartucho que utiliza el filtro esta certificado por IAPMO R&amp;T según NSF/ANSI Standrd 42 para la reducción de cloramina, sabor y olor a cloro y partículas de clase I; NSF/ANSI Standar 53 para la reducción de plomo, quistes, COV, MTBE y turbidez; Norma NSF/ANSI 372 para el cumplimiento de productos sin plomo en virtud de la Ley de Agua Potable Segura de los EE. UU. cuando se utiliza en los sistemas CT-45E o UC-45E.</p><p>La instalación del filtro es muy sencilla y se realiza debajo del fregadero, conectándose a su propio CWF (Clean Water Faucet). El grifo electrónico del sistema UC45 SE es pequeño y elegante, por lo que se coloca en cualquier parte del fregadero que resulte conveniente para no estorbar la salida del agua del fregadero.&nbsp;</p><p><strong>Si requiere información más detallada de las caracteríticas del filtro por favor revise el pdf que se encuentra disponible en esta página o escríbanos.</strong></p>', 'Sistema de filtración para uso doméstico para colocarse por debajo del fregadero. Con una elegante grifo electrónico.', '1', '1', NULL, 2, 522222.00, 1.00, 522222.00, '0', 'https://awitazul.com/product-thumbnails/174121942480796ca68b.png', 'https://awitazul.com/product-videos/1741219741e4feb44611.mp4', 'https://awitazul.com/product-pdfs/1739901894db18778697.pdf', 'Sistema de filtración para debajo del fregadero', 'El mejor sistema de filtración de agua para uso domestico con facil instalación debajo del fregadero.', 'sistema de filtración, filtración de agua, filtros de agua,', 'Under Counter Filter UC45', 'under-counter-filter-uc45', '<p>Drinking water purification is achieved with innovative MicroTrapp™ technology. This technology allows the system to be tested and certified by the National Sanitary Institution (NSF) for performance in accordance with ANSI/NSF Standard 42 Class I standards for chlorine retention, suspended solids removal, and elimination of unpleasant odors and tastes, as well as ANSI/NSF Standard 53 for the retention of organic industrial contaminants, pesticides, herbicides, chlorination byproducts (THMs), MTBE, turbidity, lead, microorganisms such as Cryptosporidium and Giardia, etc.</p><p><br></p><p>The filtration process is as follows: Tap water enters through the top of the filter. Once inside the filter, the water, due to the pressure it travels under, passes through the activated carbon cartridge. The water that exits the cartridge is clean water that no longer contains contaminants, organic matter, or substances that pose a risk to our health. This water continues its path to the plume installed above the sink, activating the monitoring sensor, which will indicate when it\'s time to change the cartridge.</p><p><br></p><p>The cartridge used in the filter is certified by IAPMO R&amp;T to NSF/ANSI Standard 42 for the reduction of chloramine, chlorine taste and odor, and Class I particulates; NSF/ANSI Standard 53 for the reduction of lead, cysts, VOCs, MTBE, and turbidity; and NSF/ANSI Standard 372 for compliance with lead-free products under the U.S. Safe Drinking Water Act when used in the CT-45E or UC-45E systems.</p><p><br></p><p>The filter is very easy to install and is installed under the sink, connecting to its own CWF (Clean Water Faucet). The UC45 SE system\'s electronic faucet is small and elegant, allowing it to be placed anywhere conveniently on the sink to avoid obstructing the flow of water.</p><p><br></p><p><strong>If you require more detailed information on the filter\'s features, please review the PDF available on this page or write to us.</strong></p>', 'Under Counter Filtration System for domestic use. With an elegant  electronic faucet.', NULL, NULL, 'Under Counter Water Filtration System for domestic use', 'The best under counter water filtration system for domestic use.', 'water filter, water filter system,', '2025-02-18 13:04:54', '2025-04-15 14:26:01'),
(12, 11, 'Cuchillo Chef marca H&S', 'cuchillo-chef-marca-hs', '<p>Un cuchillo de cocina multiusos que corta, pica y rebana con facilidad. También conocido como cuchillo de cocinero, su peso, estabilidad y equilibrio le permiten ser utilizado en tareas de cocina exigentes.</p><p>Los cuchillos Hammer Stahl utilizan acero inoxidable X50CrMoV15 forjado en Alemania para un filo superior y una larga durabilidad.</p><p>El diseño de espiga cuádruple, con el acero del mango expuesto en los cuatro lados, proporciona un equilibrio excepcional y una comodidad superior.</p><p><br></p><p>Longitud de la hoja: 20 cm</p><p>Longitud del mango: 12,7 cm</p>', 'Los mejores cuchillos de fabricación Americana', '1', '1', NULL, 5, NULL, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/17412231362b0f1e92e0.png', NULL, NULL, 'Cuchillo para chef H&S', 'Cuchillo para chef marca H&S de manofactura americana', 'cuchillo de chef, cuchillo H&S, cuchillo para chef marca H&S', 'H&S Chef Knife', 'hs-chef-knife', '<p>A multipurpose kitchen knife that chops, dices, and slices with ease. Also known as a chef\'s knife, its weight, stability, and balance allow it to be used for demanding kitchen tasks.</p><p><br></p><p>Hammer Stahl knives use X50CrMoV15 stainless steel forged in Germany for a superior edge and long-lasting durability.</p><p><br></p><p>The quadruple tang design, with exposed handle steel on all four sides, provides exceptional balance and superior comfort.</p><p><br></p><p>Blade length: 20 cm</p><p>Handle length: 12.7 cm</p>', 'The best American-made knives', NULL, NULL, 'Chef knife all stainless steel', 'Chef knife the best American-made brand', 'chef knife, chef knife H&S', '2025-03-05 20:05:36', '2025-04-15 18:24:08'),
(15, 13, 'Ollas y sartenes New Era de 7 capas', 'ollas-y-sartenes-new-era-de-7-capas', '<p>Contamos con diversos modelos y tamaños de las ollas y sartenes de la marca NEW ERA. Un producto americano 100% garantizado, con renombre mundial y calidad insuperable.</p><p><br></p><p>Pregunte a nuestro representante por los sets o piezas separadas de su preferencia.</p><p><br></p><p>Contamos tambien con repuestos para sus ollas y sartenes. Preguntenos.</p>', 'Ollas y sartenes marca New Era de 7 capas. Diferentes tamaños', '1', '1', NULL, 5, NULL, NULL, NULL, '0', 'https://awitazul.com/product-thumbnails/1745541421beee0f5f80.jpg', NULL, NULL, 'New Era ollas y sartenes', 'Ollas y sartenes de la marca New Era', 'New Era, ollas y sartenes', 'New Era cookware', 'new-era-cookware', '<p>We carry various models and sizes of NEW ERA pots and pans. A 100% guaranteed American product, with a worldwide reputation and unsurpassed quality.</p><p><br></p><p>Ask our representative about the sets or individual pieces of your choice.</p><p><br></p><p>We also carry spare parts for your pots and pans. Just ask.</p>', 'New Era cookware', NULL, NULL, 'New Era', 'New Era', 'New Era', '2025-04-24 20:35:38', '2025-04-24 20:39:05');

-- --------------------------------------------------------

--
-- Table structure for table `products_quality_quiz`
--

CREATE TABLE `products_quality_quiz` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `question_1` varchar(191) DEFAULT NULL,
  `answer_1` text DEFAULT NULL,
  `question_2` varchar(191) DEFAULT NULL,
  `answer_2` text DEFAULT NULL,
  `question_3` varchar(191) DEFAULT NULL,
  `answer_3` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_quality_quiz`
--

INSERT INTO `products_quality_quiz` (`id`, `product_id`, `question_1`, `answer_1`, `question_2`, `answer_2`, `question_3`, `answer_3`, `created_at`, `updated_at`) VALUES
(1, 11, 'How would you rate the attention of our representative?', 'good', 'How do you rate the quality of our products?', 'bad', 'Would you recommend our products and services to others?', 'neutral', '2025-06-25 06:57:06', '2025-06-25 06:57:06'),
(2, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 07:02:23', '2025-06-25 07:02:23'),
(3, 11, 'How would you rate the attention of our representative?', 'good', 'How do you rate the quality of our products?', 'neutral', 'Would you recommend our products and services to others?', 'good', '2025-06-25 07:02:33', '2025-06-25 07:02:33'),
(4, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 19:12:20', '2025-06-25 19:12:20'),
(5, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 19:34:46', '2025-06-25 19:34:46'),
(6, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', '', 'Would you recommend our products and services to others?', '', '2025-06-25 20:12:54', '2025-06-25 20:12:54'),
(7, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', '', 'Would you recommend our products and services to others?', '', '2025-06-25 20:31:38', '2025-06-25 20:31:38'),
(8, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', '', 'Would you recommend our products and services to others?', '', '2025-06-25 20:32:53', '2025-06-25 20:32:53'),
(9, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'bad', 'Would you recommend our products and services to others?', 'average', '2025-06-25 20:33:06', '2025-06-25 20:33:06'),
(10, 11, 'How would you rate the attention of our representative?', 'good', 'How do you rate the quality of our products?', 'bad', 'Would you recommend our products and services to others?', 'bad', '2025-06-25 20:38:36', '2025-06-25 20:38:36'),
(11, 11, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'very_good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 20:39:54', '2025-06-25 20:39:54'),
(12, 4, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'average', 'Would you recommend our products and services to others?', 'average', '2025-06-25 20:42:05', '2025-06-25 20:42:05'),
(13, 4, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'very_good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 20:42:25', '2025-06-25 20:42:25'),
(14, 4, 'How would you rate the attention of our representative?', 'good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', 'good', '2025-06-25 20:43:12', '2025-06-25 20:43:12'),
(15, 4, 'How would you rate the attention of our representative?', 'very_bad', 'How do you rate the quality of our products?', 'very_bad', 'Would you recommend our products and services to others?', 'very_bad', '2025-06-25 20:43:46', '2025-06-25 20:43:46'),
(16, 5, 'How would you rate the attention of our representative?', 'good', 'How do you rate the quality of our products?', 'average', 'Would you recommend our products and services to others?', 'bad', '2025-06-25 20:44:38', '2025-06-25 20:44:38'),
(17, 2, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', '', '2025-06-25 20:45:05', '2025-06-25 20:45:05'),
(18, 2, 'How would you rate the attention of our representative?', 'very_good', 'How do you rate the quality of our products?', 'good', 'Would you recommend our products and services to others?', 'very_good', '2025-06-25 20:46:18', '2025-06-25 20:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `product_galleries`
--

CREATE TABLE `product_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_galleries`
--

INSERT INTO `product_galleries` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(12, 11, 'https://awitazul.com/product-gallery/1739904432793f293621.jpg', '2025-02-18 13:47:12', '2025-02-18 13:47:12'),
(13, 11, 'https://awitazul.com/product-gallery/17399044326b59688c31.jpg', '2025-02-18 13:47:12', '2025-02-18 13:47:12'),
(15, 3, 'https://awitazul.com/product-gallery/1741223444af6491ad9f.jpg', '2025-03-05 20:10:44', '2025-03-05 20:10:44'),
(46, 6, 'https://awitazul.com/product-gallery/1744329721058a2b689d.jpg', '2025-04-10 20:02:01', '2025-04-10 20:02:01'),
(47, 6, 'https://awitazul.com/product-gallery/1744329721d61e916748.jpg', '2025-04-10 20:02:01', '2025-04-10 20:02:01'),
(48, 6, 'https://awitazul.com/product-gallery/174432972103c98c688e.jpg', '2025-04-10 20:02:01', '2025-04-10 20:02:01');

-- --------------------------------------------------------

--
-- Table structure for table `product_rating_averages`
--

CREATE TABLE `product_rating_averages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `question_1_average` varchar(191) DEFAULT NULL,
  `answer_1_average` text DEFAULT NULL,
  `question_2_average` varchar(191) DEFAULT NULL,
  `answer_2_average` text DEFAULT NULL,
  `question_3_average` varchar(191) DEFAULT NULL,
  `answer_3_average` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_rating_averages`
--

INSERT INTO `product_rating_averages` (`id`, `product_id`, `question_1_average`, `answer_1_average`, `question_2_average`, `answer_2_average`, `question_3_average`, `answer_3_average`, `created_at`, `updated_at`) VALUES
(1, 11, '¿Cómo califica la atención de nuestro representante?', 'very_good', '¿Cómo califica la calidad de nuestros productos?', 'neutral', 'Recomendaria nuestros productos y servicios a otro?', 'good', '2025-06-25 07:02:23', '2025-06-25 20:38:36'),
(2, 4, '¿Cómo califica la atención de nuestro representante?', 'good', '¿Cómo califica la calidad de nuestros productos?', 'neutral', 'Recomendaria nuestros productos y servicios a otro?', 'neutral', '2025-06-25 20:42:05', '2025-06-25 20:43:46'),
(3, 5, '¿Cómo califica la atención de nuestro representante?', 'good', '¿Cómo califica la calidad de nuestros productos?', 'neutral', 'Recomendaria nuestros productos y servicios a otro?', 'bad', '2025-06-25 20:44:38', '2025-06-25 20:44:38'),
(4, 2, '¿Cómo califica la atención de nuestro representante?', 'very_good', '¿Cómo califica la calidad de nuestros productos?', 'good', 'Recomendaria nuestros productos y servicios a otro?', 'good', '2025-06-25 20:45:05', '2025-06-25 20:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `zipcode` varchar(191) DEFAULT NULL,
  `question_1` varchar(191) DEFAULT NULL,
  `answer_1` varchar(191) DEFAULT NULL,
  `question_2` varchar(191) DEFAULT NULL,
  `answer_2` varchar(191) DEFAULT NULL,
  `question_3` varchar(191) DEFAULT NULL,
  `answer_3` text DEFAULT NULL,
  `link` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `zipcode`, `question_1`, `answer_1`, `question_2`, `answer_2`, `question_3`, `answer_3`, `link`, `created_at`, `updated_at`) VALUES
(1, '123', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características:', '-', '¿En qué área y en qué ciudad vive?', 'hgjdaw ijuakjhdwkawnd', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 02:56:07', '2025-05-21 02:56:07'),
(2, '1234', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Mal olor', 'El agua que usted consume en casa presenta alguna de estas características:', 'Mal olor', '¿En qué área y en qué ciudad vive?', 'fw vsaddw', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 02:57:10', '2025-05-21 02:57:10'),
(3, '123', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Mal olor', 'El agua que usted consume en casa presenta alguna de estas características:', 'Mal olor', '¿En qué área y en qué ciudad vive?', 'ddawdawddwa', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 03:11:09', '2025-05-21 03:11:09'),
(4, '12345', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características:', '-', '¿En qué área y en qué ciudad vive?', 'q2deq2', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 04:27:28', '2025-05-21 04:27:28'),
(5, '451234', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Color turbio', 'El agua que usted consume en casa presenta alguna de estas características:', 'Color turbio', '¿En qué área y en qué ciudad vive?', 'daw adwwad', 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45', '2025-05-21 04:28:29', '2025-05-21 04:28:29'),
(6, 'dew', '¿El agua que usted consume en casa es filtrada, del grifo o la compra?', 'Mal olor', 'El agua que usted consume en casa presenta alguna de estas características:', 'Mal olor', '¿En qué área y en qué ciudad vive?', 'dawd', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 04:30:51', '2025-05-21 04:30:51'),
(7, '124564', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'wd awdawqda', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 19:00:47', '2025-05-21 19:00:47'),
(8, '31232131', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', '213123', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 19:02:39', '2025-05-21 19:02:39'),
(9, 'dawdawd', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'dawd awd', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 19:03:26', '2025-05-21 19:03:26'),
(10, '12313', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Color turbio', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', 'Color turbio', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', '312 2ee', 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45', '2025-05-21 19:05:31', '2025-05-21 19:05:31'),
(11, '123df', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'eqw d wad', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 19:29:31', '2025-05-21 19:29:31'),
(12, '213456', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'dwa adw', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-21 19:30:53', '2025-05-21 19:30:53'),
(13, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', '-', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'feswaf', '-', '2025-05-21 20:42:06', '2025-05-21 20:42:06'),
(14, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', '-', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'rfwqa', '-', '2025-05-21 20:42:42', '2025-05-21 20:42:42'),
(15, '12sqw', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', '¿En qué área y en qué ciudad vive? / In which area and city do you live?', 'daw', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-22 03:27:02', '2025-05-22 03:27:02'),
(16, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Comprada', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', '-', 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?', 'daw awdaw', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-26 05:22:59', '2025-05-26 05:22:59'),
(17, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Color turbio', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', 'Color turbio', 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?', 'dwaw dwaw', 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45', '2025-05-26 05:24:16', '2025-05-26 05:24:16'),
(18, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Color turbio', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', 'Color turbio', 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?', 'daw aqwdaw', 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45', '2025-05-26 05:30:16', '2025-05-26 05:30:16'),
(19, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Color turbio', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', 'Color turbio', 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?', 'dwa', 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45', '2025-05-27 00:26:49', '2025-05-27 00:26:49'),
(20, '-', '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?', 'Mal olor', 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ', 'Mal olor', 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?', 'few', 'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico', '2025-05-27 00:46:24', '2025-05-27 00:46:24');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `priority` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `priority`, `created_at`, `updated_at`, `slug`) VALUES
(1, 'Admin', '0', '2025-01-24 11:58:37', '2025-01-24 11:58:37', 'admin'),
(2, 'Directorate', '1', '2025-01-24 11:58:37', '2025-01-24 11:58:37', 'directorate'),
(3, 'Training', '2', '2025-01-24 11:58:37', '2025-01-24 11:58:37', 'training'),
(4, 'Group', '3', '2025-01-24 11:58:37', '2025-01-24 11:58:37', 'group'),
(5, 'Unit', '4', '2025-01-24 11:58:37', '2025-01-24 11:58:37', 'unit');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `en_message` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `image`, `name`, `city`, `message`, `en_message`, `created_at`, `updated_at`) VALUES
(1, 'https://awitazul.com/testimonial-image/1740593137319aa7275c.png', 'Juan Ortiz', 'Queens, NY', 'Excelente servicio, un trato muy amable y profesionalismo.', NULL, '2025-02-26 13:05:37', '2025-02-26 13:05:37'),
(2, 'https://cdn-icons-png.flaticon.com/512/1177/1177568.png', 'KRITI KUMARI', NULL, 'test saadfsf', NULL, '2025-04-08 07:13:42', '2025-04-08 07:13:42'),
(3, 'https://cdn-icons-png.flaticon.com/512/1177/1177568.png', 'Lilia Rodriguez', NULL, 'El Sr. Jorge siempre esta al pendiente del cambio de mi cartucho y me ha traido esta manguera para remplazar la mía vieja y funciona perfectamente. Estoy muy contenta con todo el servicio y la atención que brinda el Sr. Jorge.', NULL, '2025-04-08 13:10:52', '2025-04-08 13:41:39');

-- --------------------------------------------------------

--
-- Table structure for table `timezones`
--

CREATE TABLE `timezones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `offset` varchar(191) NOT NULL,
  `diff_from_gtm` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timezones`
--

INSERT INTO `timezones` (`id`, `name`, `offset`, `diff_from_gtm`, `created_at`, `updated_at`) VALUES
(1, 'Africa/Abidjan', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(2, 'Africa/Accra', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(3, 'Africa/Addis_Ababa', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(4, 'Africa/Algiers', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(5, 'Africa/Asmara', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(6, 'Africa/Bamako', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(7, 'Africa/Bangui', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(8, 'Africa/Banjul', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(9, 'Africa/Bissau', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(10, 'Africa/Blantyre', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(11, 'Africa/Brazzaville', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(12, 'Africa/Bujumbura', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(13, 'Africa/Cairo', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(14, 'Africa/Casablanca', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(15, 'Africa/Ceuta', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(16, 'Africa/Conakry', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(17, 'Africa/Dakar', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(18, 'Africa/Dar_es_Salaam', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(19, 'Africa/Djibouti', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(20, 'Africa/Douala', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(21, 'Africa/El_Aaiun', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(22, 'Africa/Freetown', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(23, 'Africa/Gaborone', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(24, 'Africa/Harare', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(25, 'Africa/Johannesburg', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(26, 'Africa/Juba', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(27, 'Africa/Kampala', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(28, 'Africa/Khartoum', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(29, 'Africa/Kigali', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(30, 'Africa/Kinshasa', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(31, 'Africa/Lagos', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(32, 'Africa/Libreville', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(33, 'Africa/Lome', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(34, 'Africa/Luanda', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(35, 'Africa/Lubumbashi', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(36, 'Africa/Lusaka', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(37, 'Africa/Malabo', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(38, 'Africa/Maputo', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(39, 'Africa/Maseru', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(40, 'Africa/Mbabane', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(41, 'Africa/Mogadishu', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(42, 'Africa/Monrovia', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(43, 'Africa/Nairobi', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(44, 'Africa/Ndjamena', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(45, 'Africa/Niamey', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(46, 'Africa/Nouakchott', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(47, 'Africa/Ouagadougou', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(48, 'Africa/Porto-Novo', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(49, 'Africa/Sao_Tome', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(50, 'Africa/Tripoli', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(51, 'Africa/Tunis', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(52, 'Africa/Windhoek', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(53, 'America/Adak', '-10:00', 'UTC/GMT -10:00', '2025-01-23 20:28:37', '2025-01-23 20:28:37'),
(54, 'America/Anchorage', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(55, 'America/Anguilla', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(56, 'America/Antigua', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(57, 'America/Araguaina', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(58, 'America/Argentina/Buenos_Aires', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(59, 'America/Argentina/Catamarca', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(60, 'America/Argentina/Cordoba', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(61, 'America/Argentina/Jujuy', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(62, 'America/Argentina/La_Rioja', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(63, 'America/Argentina/Mendoza', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(64, 'America/Argentina/Rio_Gallegos', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(65, 'America/Argentina/Salta', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(66, 'America/Argentina/San_Juan', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(67, 'America/Argentina/San_Luis', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(68, 'America/Argentina/Tucuman', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(69, 'America/Argentina/Ushuaia', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(70, 'America/Aruba', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(71, 'America/Asuncion', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(72, 'America/Atikokan', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(73, 'America/Bahia', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(74, 'America/Bahia_Banderas', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(75, 'America/Barbados', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(76, 'America/Belem', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(77, 'America/Belize', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(78, 'America/Blanc-Sablon', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(79, 'America/Boa_Vista', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(80, 'America/Bogota', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(81, 'America/Boise', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(82, 'America/Cambridge_Bay', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(83, 'America/Campo_Grande', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(84, 'America/Cancun', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(85, 'America/Caracas', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(86, 'America/Cayenne', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(87, 'America/Cayman', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(88, 'America/Chicago', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(89, 'America/Chihuahua', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(90, 'America/Ciudad_Juarez', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(91, 'America/Costa_Rica', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(92, 'America/Creston', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(93, 'America/Cuiaba', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(94, 'America/Curacao', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(95, 'America/Danmarkshavn', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(96, 'America/Dawson', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(97, 'America/Dawson_Creek', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(98, 'America/Denver', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(99, 'America/Detroit', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(100, 'America/Dominica', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(101, 'America/Edmonton', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(102, 'America/Eirunepe', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(103, 'America/El_Salvador', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(104, 'America/Fort_Nelson', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(105, 'America/Fortaleza', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(106, 'America/Glace_Bay', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(107, 'America/Goose_Bay', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(108, 'America/Grand_Turk', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(109, 'America/Grenada', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(110, 'America/Guadeloupe', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(111, 'America/Guatemala', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(112, 'America/Guayaquil', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(113, 'America/Guyana', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(114, 'America/Halifax', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(115, 'America/Havana', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(116, 'America/Hermosillo', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(117, 'America/Indiana/Indianapolis', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(118, 'America/Indiana/Knox', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(119, 'America/Indiana/Marengo', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(120, 'America/Indiana/Petersburg', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(121, 'America/Indiana/Tell_City', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(122, 'America/Indiana/Vevay', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(123, 'America/Indiana/Vincennes', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(124, 'America/Indiana/Winamac', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(125, 'America/Inuvik', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(126, 'America/Iqaluit', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(127, 'America/Jamaica', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(128, 'America/Juneau', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(129, 'America/Kentucky/Louisville', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(130, 'America/Kentucky/Monticello', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(131, 'America/Kralendijk', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(132, 'America/La_Paz', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(133, 'America/Lima', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(134, 'America/Los_Angeles', '-08:00', 'UTC/GMT -08:00', '2025-01-23 22:28:37', '2025-01-23 22:28:37'),
(135, 'America/Lower_Princes', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(136, 'America/Maceio', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(137, 'America/Managua', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(138, 'America/Manaus', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(139, 'America/Marigot', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(140, 'America/Martinique', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(141, 'America/Matamoros', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(142, 'America/Mazatlan', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(143, 'America/Menominee', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(144, 'America/Merida', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(145, 'America/Metlakatla', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(146, 'America/Mexico_City', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(147, 'America/Miquelon', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(148, 'America/Moncton', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(149, 'America/Monterrey', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(150, 'America/Montevideo', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(151, 'America/Montserrat', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(152, 'America/Nassau', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(153, 'America/New_York', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(154, 'America/Nome', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(155, 'America/Noronha', '-02:00', 'UTC/GMT -02:00', '2025-01-24 04:28:37', '2025-01-24 04:28:37'),
(156, 'America/North_Dakota/Beulah', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(157, 'America/North_Dakota/Center', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(158, 'America/North_Dakota/New_Salem', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(159, 'America/Nuuk', '-02:00', 'UTC/GMT -02:00', '2025-01-24 04:28:37', '2025-01-24 04:28:37'),
(160, 'America/Ojinaga', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(161, 'America/Panama', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(162, 'America/Paramaribo', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(163, 'America/Phoenix', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(164, 'America/Port-au-Prince', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(165, 'America/Port_of_Spain', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(166, 'America/Porto_Velho', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(167, 'America/Puerto_Rico', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(168, 'America/Punta_Arenas', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(169, 'America/Rankin_Inlet', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(170, 'America/Recife', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(171, 'America/Regina', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(172, 'America/Resolute', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(173, 'America/Rio_Branco', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(174, 'America/Santarem', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(175, 'America/Santiago', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(176, 'America/Santo_Domingo', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(177, 'America/Sao_Paulo', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(178, 'America/Scoresbysund', '-02:00', 'UTC/GMT -02:00', '2025-01-24 04:28:37', '2025-01-24 04:28:37'),
(179, 'America/Sitka', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(180, 'America/St_Barthelemy', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(181, 'America/St_Johns', '-03:30', 'UTC/GMT -03:30', '2025-01-24 02:58:37', '2025-01-24 02:58:37'),
(182, 'America/St_Kitts', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(183, 'America/St_Lucia', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(184, 'America/St_Thomas', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(185, 'America/St_Vincent', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(186, 'America/Swift_Current', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(187, 'America/Tegucigalpa', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(188, 'America/Thule', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(189, 'America/Tijuana', '-08:00', 'UTC/GMT -08:00', '2025-01-23 22:28:37', '2025-01-23 22:28:37'),
(190, 'America/Toronto', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(191, 'America/Tortola', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(192, 'America/Vancouver', '-08:00', 'UTC/GMT -08:00', '2025-01-23 22:28:37', '2025-01-23 22:28:37'),
(193, 'America/Whitehorse', '-07:00', 'UTC/GMT -07:00', '2025-01-23 23:28:37', '2025-01-23 23:28:37'),
(194, 'America/Winnipeg', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(195, 'America/Yakutat', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(196, 'Antarctica/Casey', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(197, 'Antarctica/Davis', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(198, 'Antarctica/DumontDUrville', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(199, 'Antarctica/Macquarie', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(200, 'Antarctica/Mawson', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(201, 'Antarctica/McMurdo', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(202, 'Antarctica/Palmer', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(203, 'Antarctica/Rothera', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(204, 'Antarctica/Syowa', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(205, 'Antarctica/Troll', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(206, 'Antarctica/Vostok', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(207, 'Arctic/Longyearbyen', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(208, 'Asia/Aden', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(209, 'Asia/Almaty', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(210, 'Asia/Amman', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(211, 'Asia/Anadyr', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(212, 'Asia/Aqtau', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(213, 'Asia/Aqtobe', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(214, 'Asia/Ashgabat', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(215, 'Asia/Atyrau', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(216, 'Asia/Baghdad', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(217, 'Asia/Bahrain', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(218, 'Asia/Baku', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(219, 'Asia/Bangkok', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(220, 'Asia/Barnaul', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(221, 'Asia/Beirut', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(222, 'Asia/Bishkek', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(223, 'Asia/Brunei', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(224, 'Asia/Chita', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(225, 'Asia/Choibalsan', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(226, 'Asia/Colombo', '+05:30', 'UTC/GMT +05:30', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(227, 'Asia/Damascus', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(228, 'Asia/Dhaka', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(229, 'Asia/Dili', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(230, 'Asia/Dubai', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(231, 'Asia/Dushanbe', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(232, 'Asia/Famagusta', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(233, 'Asia/Gaza', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(234, 'Asia/Hebron', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(235, 'Asia/Ho_Chi_Minh', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(236, 'Asia/Hong_Kong', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(237, 'Asia/Hovd', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(238, 'Asia/Irkutsk', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(239, 'Asia/Jakarta', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(240, 'Asia/Jayapura', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(241, 'Asia/Jerusalem', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(242, 'Asia/Kabul', '+04:30', 'UTC/GMT +04:30', '2025-01-24 10:58:37', '2025-01-24 10:58:37'),
(243, 'Asia/Kamchatka', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(244, 'Asia/Karachi', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(245, 'Asia/Kathmandu', '+05:45', 'UTC/GMT +05:45', '2025-01-24 12:13:37', '2025-01-24 12:13:37'),
(246, 'Asia/Khandyga', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(247, 'Asia/Kolkata', '+05:30', 'UTC/GMT +05:30', '2025-01-24 11:58:37', '2025-01-24 11:58:37'),
(248, 'Asia/Krasnoyarsk', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(249, 'Asia/Kuala_Lumpur', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(250, 'Asia/Kuching', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(251, 'Asia/Kuwait', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(252, 'Asia/Macau', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(253, 'Asia/Magadan', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(254, 'Asia/Makassar', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(255, 'Asia/Manila', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(256, 'Asia/Muscat', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(257, 'Asia/Nicosia', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(258, 'Asia/Novokuznetsk', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(259, 'Asia/Novosibirsk', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(260, 'Asia/Omsk', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(261, 'Asia/Oral', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(262, 'Asia/Phnom_Penh', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(263, 'Asia/Pontianak', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(264, 'Asia/Pyongyang', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(265, 'Asia/Qatar', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(266, 'Asia/Qostanay', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(267, 'Asia/Qyzylorda', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(268, 'Asia/Riyadh', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(269, 'Asia/Sakhalin', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(270, 'Asia/Samarkand', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(271, 'Asia/Seoul', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(272, 'Asia/Shanghai', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(273, 'Asia/Singapore', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(274, 'Asia/Srednekolymsk', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(275, 'Asia/Taipei', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(276, 'Asia/Tashkent', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(277, 'Asia/Tbilisi', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(278, 'Asia/Tehran', '+03:30', 'UTC/GMT +03:30', '2025-01-24 09:58:37', '2025-01-24 09:58:37'),
(279, 'Asia/Thimphu', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(280, 'Asia/Tokyo', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(281, 'Asia/Tomsk', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(282, 'Asia/Ulaanbaatar', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(283, 'Asia/Urumqi', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(284, 'Asia/Ust-Nera', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(285, 'Asia/Vientiane', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(286, 'Asia/Vladivostok', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(287, 'Asia/Yakutsk', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(288, 'Asia/Yangon', '+06:30', 'UTC/GMT +06:30', '2025-01-24 12:58:37', '2025-01-24 12:58:37'),
(289, 'Asia/Yekaterinburg', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(290, 'Asia/Yerevan', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(291, 'Atlantic/Azores', '-01:00', 'UTC/GMT -01:00', '2025-01-24 05:28:37', '2025-01-24 05:28:37'),
(292, 'Atlantic/Bermuda', '-04:00', 'UTC/GMT -04:00', '2025-01-24 02:28:37', '2025-01-24 02:28:37'),
(293, 'Atlantic/Canary', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(294, 'Atlantic/Cape_Verde', '-01:00', 'UTC/GMT -01:00', '2025-01-24 05:28:37', '2025-01-24 05:28:37'),
(295, 'Atlantic/Faroe', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(296, 'Atlantic/Madeira', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(297, 'Atlantic/Reykjavik', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(298, 'Atlantic/South_Georgia', '-02:00', 'UTC/GMT -02:00', '2025-01-24 04:28:37', '2025-01-24 04:28:37'),
(299, 'Atlantic/St_Helena', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(300, 'Atlantic/Stanley', '-03:00', 'UTC/GMT -03:00', '2025-01-24 03:28:37', '2025-01-24 03:28:37'),
(301, 'Australia/Adelaide', '+10:30', 'UTC/GMT +10:30', '2025-01-24 16:58:37', '2025-01-24 16:58:37'),
(302, 'Australia/Brisbane', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(303, 'Australia/Broken_Hill', '+10:30', 'UTC/GMT +10:30', '2025-01-24 16:58:37', '2025-01-24 16:58:37'),
(304, 'Australia/Darwin', '+09:30', 'UTC/GMT +09:30', '2025-01-24 15:58:37', '2025-01-24 15:58:37'),
(305, 'Australia/Eucla', '+08:45', 'UTC/GMT +08:45', '2025-01-24 15:13:37', '2025-01-24 15:13:37'),
(306, 'Australia/Hobart', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(307, 'Australia/Lindeman', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(308, 'Australia/Lord_Howe', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(309, 'Australia/Melbourne', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(310, 'Australia/Perth', '+08:00', 'UTC/GMT +08:00', '2025-01-24 14:28:37', '2025-01-24 14:28:37'),
(311, 'Australia/Sydney', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(312, 'Europe/Amsterdam', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(313, 'Europe/Andorra', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(314, 'Europe/Astrakhan', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(315, 'Europe/Athens', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(316, 'Europe/Belgrade', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(317, 'Europe/Berlin', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(318, 'Europe/Bratislava', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(319, 'Europe/Brussels', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(320, 'Europe/Bucharest', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(321, 'Europe/Budapest', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(322, 'Europe/Busingen', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(323, 'Europe/Chisinau', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(324, 'Europe/Copenhagen', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(325, 'Europe/Dublin', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(326, 'Europe/Gibraltar', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(327, 'Europe/Guernsey', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(328, 'Europe/Helsinki', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(329, 'Europe/Isle_of_Man', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(330, 'Europe/Istanbul', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(331, 'Europe/Jersey', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(332, 'Europe/Kaliningrad', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(333, 'Europe/Kirov', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(334, 'Europe/Kyiv', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(335, 'Europe/Lisbon', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(336, 'Europe/Ljubljana', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(337, 'Europe/London', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37'),
(338, 'Europe/Luxembourg', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(339, 'Europe/Madrid', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(340, 'Europe/Malta', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(341, 'Europe/Mariehamn', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(342, 'Europe/Minsk', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(343, 'Europe/Monaco', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(344, 'Europe/Moscow', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(345, 'Europe/Oslo', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(346, 'Europe/Paris', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(347, 'Europe/Podgorica', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(348, 'Europe/Prague', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(349, 'Europe/Riga', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(350, 'Europe/Rome', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(351, 'Europe/Samara', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(352, 'Europe/San_Marino', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(353, 'Europe/Sarajevo', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(354, 'Europe/Saratov', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(355, 'Europe/Simferopol', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(356, 'Europe/Skopje', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(357, 'Europe/Sofia', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(358, 'Europe/Stockholm', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(359, 'Europe/Tallinn', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(360, 'Europe/Tirane', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(361, 'Europe/Ulyanovsk', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(362, 'Europe/Vaduz', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(363, 'Europe/Vatican', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(364, 'Europe/Vienna', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(365, 'Europe/Vilnius', '+02:00', 'UTC/GMT +02:00', '2025-01-24 08:28:37', '2025-01-24 08:28:37'),
(366, 'Europe/Volgograd', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(367, 'Europe/Warsaw', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(368, 'Europe/Zagreb', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(369, 'Europe/Zurich', '+01:00', 'UTC/GMT +01:00', '2025-01-24 07:28:37', '2025-01-24 07:28:37'),
(370, 'Indian/Antananarivo', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(371, 'Indian/Chagos', '+06:00', 'UTC/GMT +06:00', '2025-01-24 12:28:37', '2025-01-24 12:28:37'),
(372, 'Indian/Christmas', '+07:00', 'UTC/GMT +07:00', '2025-01-24 13:28:37', '2025-01-24 13:28:37'),
(373, 'Indian/Cocos', '+06:30', 'UTC/GMT +06:30', '2025-01-24 12:58:37', '2025-01-24 12:58:37'),
(374, 'Indian/Comoro', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(375, 'Indian/Kerguelen', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(376, 'Indian/Mahe', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(377, 'Indian/Maldives', '+05:00', 'UTC/GMT +05:00', '2025-01-24 11:28:37', '2025-01-24 11:28:37'),
(378, 'Indian/Mauritius', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(379, 'Indian/Mayotte', '+03:00', 'UTC/GMT +03:00', '2025-01-24 09:28:37', '2025-01-24 09:28:37'),
(380, 'Indian/Reunion', '+04:00', 'UTC/GMT +04:00', '2025-01-24 10:28:37', '2025-01-24 10:28:37'),
(381, 'Pacific/Apia', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(382, 'Pacific/Auckland', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(383, 'Pacific/Bougainville', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(384, 'Pacific/Chatham', '+13:45', 'UTC/GMT +13:45', '2025-01-24 20:13:37', '2025-01-24 20:13:37'),
(385, 'Pacific/Chuuk', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(386, 'Pacific/Easter', '-05:00', 'UTC/GMT -05:00', '2025-01-24 01:28:37', '2025-01-24 01:28:37'),
(387, 'Pacific/Efate', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(388, 'Pacific/Fakaofo', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(389, 'Pacific/Fiji', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(390, 'Pacific/Funafuti', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(391, 'Pacific/Galapagos', '-06:00', 'UTC/GMT -06:00', '2025-01-24 00:28:37', '2025-01-24 00:28:37'),
(392, 'Pacific/Gambier', '-09:00', 'UTC/GMT -09:00', '2025-01-23 21:28:37', '2025-01-23 21:28:37'),
(393, 'Pacific/Guadalcanal', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(394, 'Pacific/Guam', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(395, 'Pacific/Honolulu', '-10:00', 'UTC/GMT -10:00', '2025-01-23 20:28:37', '2025-01-23 20:28:37'),
(396, 'Pacific/Kanton', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(397, 'Pacific/Kiritimati', '+14:00', 'UTC/GMT +14:00', '2025-01-24 20:28:37', '2025-01-24 20:28:37'),
(398, 'Pacific/Kosrae', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(399, 'Pacific/Kwajalein', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(400, 'Pacific/Majuro', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(401, 'Pacific/Marquesas', '-09:30', 'UTC/GMT -09:30', '2025-01-23 20:58:37', '2025-01-23 20:58:37'),
(402, 'Pacific/Midway', '-11:00', 'UTC/GMT -11:00', '2025-01-23 19:28:37', '2025-01-23 19:28:37'),
(403, 'Pacific/Nauru', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(404, 'Pacific/Niue', '-11:00', 'UTC/GMT -11:00', '2025-01-23 19:28:37', '2025-01-23 19:28:37'),
(405, 'Pacific/Norfolk', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(406, 'Pacific/Noumea', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(407, 'Pacific/Pago_Pago', '-11:00', 'UTC/GMT -11:00', '2025-01-23 19:28:37', '2025-01-23 19:28:37'),
(408, 'Pacific/Palau', '+09:00', 'UTC/GMT +09:00', '2025-01-24 15:28:37', '2025-01-24 15:28:37'),
(409, 'Pacific/Pitcairn', '-08:00', 'UTC/GMT -08:00', '2025-01-23 22:28:37', '2025-01-23 22:28:37'),
(410, 'Pacific/Pohnpei', '+11:00', 'UTC/GMT +11:00', '2025-01-24 17:28:37', '2025-01-24 17:28:37'),
(411, 'Pacific/Port_Moresby', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(412, 'Pacific/Rarotonga', '-10:00', 'UTC/GMT -10:00', '2025-01-23 20:28:37', '2025-01-23 20:28:37'),
(413, 'Pacific/Saipan', '+10:00', 'UTC/GMT +10:00', '2025-01-24 16:28:37', '2025-01-24 16:28:37'),
(414, 'Pacific/Tahiti', '-10:00', 'UTC/GMT -10:00', '2025-01-23 20:28:37', '2025-01-23 20:28:37'),
(415, 'Pacific/Tarawa', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(416, 'Pacific/Tongatapu', '+13:00', 'UTC/GMT +13:00', '2025-01-24 19:28:37', '2025-01-24 19:28:37'),
(417, 'Pacific/Wake', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(418, 'Pacific/Wallis', '+12:00', 'UTC/GMT +12:00', '2025-01-24 18:28:37', '2025-01-24 18:28:37'),
(419, 'UTC', '+00:00', 'UTC/GMT +00:00', '2025-01-24 06:28:37', '2025-01-24 06:28:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `otp` varchar(191) DEFAULT NULL,
  `otp_expiration` timestamp NULL DEFAULT NULL,
  `profile_pic` text DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone_number`, `otp`, `otp_expiration`, `profile_pic`, `role_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'hungerforcode@gmail.com', NULL, '8053', '2025-06-25 00:35:56', 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAA2RJREFUaEPtmr9r8kAYx5+CKNKhoINQoYMUOri5qnM7uzjYURBsK3RVCtriLEi1WHAqLXToH+BeNxEchdKpFgctOIh0ystzL/G9pEnucrm0pryZPC957vt5fp3E2xoMBkooFIJAIABevD4/P+Hj4wO2Xl9fFfywv78POzs7nmJZLBbw8vICGIityWSibG9vky+8BKNCoOblcvkXZHd3F+iJTY+MXuv7+/s/EMwpL8AYafwCsukwZo42BNlUGKtsMQXZNBhWyluCbAoMCwJ1MkF+GoYHghvkp2B4IWyBfDeMHQjbIN8FYxdCCMRtGBEIYRC3YEQhHIHIhnEC4RhEFoxTCCkgTmFkQEgDEYWRBSEVxC6MTAjpILwwsiFcAWHBuAHhGogZjFsQroLoYXDs5ssNrp/xKEL0UqOAz7v5huY/CE+E6JrwbGoZFbbnit1KsFsw0muERyjPPTypS98jFcSOQDv38kBJAxERJvKMGZQUECeCnDwrNbVkCJFhw1FEZAhQverUljCI04WNct2JTSEQJwuyOpCobdsgoguxAOh5kTVsgdAL+P1+OD8/h06ns9ZweXkJFxcXZDwejyGbzcJoNIJCoQCNRgOCwaAlz2q1+mKzXC5DvV5n2uQG0XtpPp/D6ekpVKtVODg40AhUBaXTachkMkQcfs7lcpYgeptGjjOzyQViFGr0OEJcX19DOBzWCMS5UqkEzWaTQPb7fbi7u2NGxcimuraiKFCpVExtMkHM8tVKHM5dXV3B/f09gaTH7XabjOm5k5MTeHx8hNlsZgiMGp6enuDh4YHcp7eJY+G/3lDI8fHxOhKHh4cacXQE9J5GSLyKxSJJN6yrZDJJnjez2ev14Pb2FtARkUiE1CCdEcJ/hqKYyWSyThd6PBwONZ7VL4q1gAAojm4QLJvdbhfy+TzE43GYTqdsEJH2R9cFpohZaqn1hN7HqKkpZtQFjGze3NyQcye4BnZC9XlpBwZor+MidNj19aQKRPGpVGrdsvUwZjZ9Ph+pmefnZ2i1WqSta0B4I0G3V0wRdRyNRokoq/ZLzx0dHa1rJJFIaNo0yyY2iFgsBmdnZ+Qg0BrE7qEa/eal3/SMNkT0OO4peKkbJEZL7Vp7e3uaDZFls1arwdvbG3nNRA7V/JpjTr/l4NkfxDvpqyH6vqsAAAAASUVORK5CYII=', 1, NULL, '$2y$10$3h.odmpnXyQkIbOVJ8oj.eVp7IdYhYqT/5BVdU0QDvq6Yg4t8PrE2', NULL, '2025-01-24 11:58:37', '2025-06-25 00:35:56'),
(2, 'admin', 'abanico0918@aol.com', NULL, '4730', '2025-04-24 20:26:20', 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAA2RJREFUaEPtmr9r8kAYx5+CKNKhoINQoYMUOri5qnM7uzjYURBsK3RVCtriLEi1WHAqLXToH+BeNxEchdKpFgctOIh0ystzL/G9pEnucrm0pryZPC957vt5fp3E2xoMBkooFIJAIABevD4/P+Hj4wO2Xl9fFfywv78POzs7nmJZLBbw8vICGIityWSibG9vky+8BKNCoOblcvkXZHd3F+iJTY+MXuv7+/s/EMwpL8AYafwCsukwZo42BNlUGKtsMQXZNBhWyluCbAoMCwJ1MkF+GoYHghvkp2B4IWyBfDeMHQjbIN8FYxdCCMRtGBEIYRC3YEQhHIHIhnEC4RhEFoxTCCkgTmFkQEgDEYWRBSEVxC6MTAjpILwwsiFcAWHBuAHhGogZjFsQroLoYXDs5ssNrp/xKEL0UqOAz7v5huY/CE+E6JrwbGoZFbbnit1KsFsw0muERyjPPTypS98jFcSOQDv38kBJAxERJvKMGZQUECeCnDwrNbVkCJFhw1FEZAhQverUljCI04WNct2JTSEQJwuyOpCobdsgoguxAOh5kTVsgdAL+P1+OD8/h06ns9ZweXkJFxcXZDwejyGbzcJoNIJCoQCNRgOCwaAlz2q1+mKzXC5DvV5n2uQG0XtpPp/D6ekpVKtVODg40AhUBaXTachkMkQcfs7lcpYgeptGjjOzyQViFGr0OEJcX19DOBzWCMS5UqkEzWaTQPb7fbi7u2NGxcimuraiKFCpVExtMkHM8tVKHM5dXV3B/f09gaTH7XabjOm5k5MTeHx8hNlsZgiMGp6enuDh4YHcp7eJY+G/3lDI8fHxOhKHh4cacXQE9J5GSLyKxSJJN6yrZDJJnjez2ev14Pb2FtARkUiE1CCdEcJ/hqKYyWSyThd6PBwONZ7VL4q1gAAojm4QLJvdbhfy+TzE43GYTqdsEJH2R9cFpohZaqn1hN7HqKkpZtQFjGze3NyQcye4BnZC9XlpBwZor+MidNj19aQKRPGpVGrdsvUwZjZ9Ph+pmefnZ2i1WqSta0B4I0G3V0wRdRyNRokoq/ZLzx0dHa1rJJFIaNo0yyY2iFgsBmdnZ+Qg0BrE7qEa/eal3/SMNkT0OO4peKkbJEZL7Vp7e3uaDZFls1arwdvbG3nNRA7V/JpjTr/l4NkfxDvpqyH6vqsAAAAASUVORK5CYII=', 1, NULL, '$2y$10$3h.odmpnXyQkIbOVJ8oj.eVp7IdYhYqT/5BVdU0QDvq6Yg4t8PrE2', NULL, '2025-01-24 11:58:37', '2025-04-24 20:26:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_blog_category_blog_id_foreign` (`blog_id`),
  ADD KEY `blog_blog_category_blog_category_id_foreign` (`blog_category_id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `blog_seos`
--
ALTER TABLE `blog_seos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_seos_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_product_id_foreign` (`product_id`);

--
-- Indexes for table `configurations`
--
ALTER TABLE `configurations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `products_quality_quiz`
--
ALTER TABLE `products_quality_quiz`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_quality_quiz_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_galleries_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_rating_averages`
--
ALTER TABLE `product_rating_averages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_rating_averages_product_id_foreign` (`product_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_priority_unique` (`priority`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timezones`
--
ALTER TABLE `timezones`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_role_id_index` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_seos`
--
ALTER TABLE `blog_seos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `configurations`
--
ALTER TABLE `configurations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `products_quality_quiz`
--
ALTER TABLE `products_quality_quiz`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product_galleries`
--
ALTER TABLE `product_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `product_rating_averages`
--
ALTER TABLE `product_rating_averages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `timezones`
--
ALTER TABLE `timezones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=420;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  ADD CONSTRAINT `blog_blog_category_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_blog_category_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD CONSTRAINT `blog_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_seos`
--
ALTER TABLE `blog_seos`
  ADD CONSTRAINT `blog_seos_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products_quality_quiz`
--
ALTER TABLE `products_quality_quiz`
  ADD CONSTRAINT `products_quality_quiz_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD CONSTRAINT `product_galleries_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_rating_averages`
--
ALTER TABLE `product_rating_averages`
  ADD CONSTRAINT `product_rating_averages_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
