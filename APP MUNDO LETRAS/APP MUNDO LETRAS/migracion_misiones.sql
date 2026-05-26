-- Ejecutar este script UNA SOLA VEZ en phpMyAdmin (pestaña SQL)
-- Agrega la clave única necesaria para el upsert de misiones diarias

ALTER TABLE `misiones_alumno`
  ADD UNIQUE KEY `uq_alumno_fecha_mision` (`alumno_id`, `fecha`, `mision_key`);
