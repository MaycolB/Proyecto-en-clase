/*
SQLyog Community v13.1.6 (64 bit)
MySQL - 10.4.20-MariaDB : Database - proyecto4b
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `reservasala` */

DROP TABLE IF EXISTS `reservasala`;

CREATE TABLE `reservasala` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `UsuarioID` int(11) DEFAULT NULL,
  `SalaConferenciaID` int(11) DEFAULT NULL,
  `FechaReserva` date DEFAULT NULL,
  `HoraInicio` time DEFAULT NULL,
  `HoraFinalizacion` time DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `reservasala` */

/*Table structure for table `salaconferencia` */

DROP TABLE IF EXISTS `salaconferencia`;

CREATE TABLE `salaconferencia` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Capacidad` int(11) DEFAULT NULL,
  `Ubicacion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `FotoSala` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Disponible` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `salaconferencia` */

insert  into `salaconferencia`(`ID`,`Nombre`,`Descripcion`,`Capacidad`,`Ubicacion`,`FotoSala`,`Disponible`) values 
(1,'Sala 1','Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.',40,'Primer Piso','sala1.jpg',1),
(2,'Sala 2','Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.',30,'Primer Piso','sala2.jpg',1),
(3,'Sala 3','Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.',100,'Segundo Piso','sala3.jpg',0);

/*Table structure for table `usuario` */

DROP TABLE IF EXISTS `usuario`;

CREATE TABLE `usuario` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Contrasena` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `TipoUsuario` enum('Administrador','UsuarioRegular') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `usuario` */

insert  into `usuario`(`ID`,`Nombre`,`Email`,`Contrasena`,`TipoUsuario`) values 
(1,'Administrador','admin@email.com','$2y$10$qqes3l9aLi8ksz0jcKIaledt/qKIqdXC0bq1f0uBr7kj4VL99je8K','Administrador'),
(2,'Invitado','guest@email.com','123456','UsuarioRegular'),
(6,'Wilson Peña','wpena@email.com','$2y$10$WP/OZUQ1JP61EgWxOi1r5Ob82TMWipb2.P7BQB1JxzujBcq.0Fu0e','Administrador');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
