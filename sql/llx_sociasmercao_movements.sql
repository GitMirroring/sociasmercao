-- Copyright (C) 2019 Pixelada S. Coop. And. <info(at)pixelada(dot)org>
--
-- This file is part of SociasMercao
--
-- SociasMercao is free software; you can redistribute it and/or modify
-- it under the terms of the GNU Affero General Public License as 
-- published by the Free Software Foundation; either version 3 of the 
-- License, or (at your option) any later version.
--
-- SociasMercao is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU Affero General Public License for more details.
--
-- You should have received a copy of the GNU Affero General Public License
-- along with SociasMercao. If not, see <http://www.gnu.org/licenses/>.

CREATE TABLE llx_sociasmercao_movements(
        -- BEGIN MODULEBUILDER FIELDS
        rowid integer AUTO_INCREMENT PRIMARY KEY NOT NULL, 
        ref varchar(128) NOT NULL, 
        label varchar(255), 
        amount double(10,2) DEFAULT 0 NOT NULL, 
        fk_soc integer, 
        description text, 
        date_creation datetime NOT NULL, 
        tms timestamp NOT NULL, 
        fk_user_creat integer NOT NULL, 
        fk_user_modif integer, 
        import_key varchar(14), 
        status integer NOT NULL,
        -- END MODULEBUILDER FIELDS
	-- ADDED
	credit_prev double(10,2) DEFAULT 0 NOT NULL,
	credit_final double(10,2) DEFAULT 0 NOT NULL,
	mov_type integer DEFAULT 0 NOT NULL,
	quota_type INTEGER DEFAULT 0
) ENGINE=innodb;
