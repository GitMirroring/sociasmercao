-- Copyright (C) 2019 Pixelada S. Coop. And. <info(at)pixelada(dot)org>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.
--
-- You should have received a copy of the GNU General Public License
-- along with this program.  If not, see http://www.gnu.org/licenses/.


-- BEGIN MODULEBUILDER INDEXES
ALTER TABLE llx_sociasmercao_quotas ADD INDEX idx_sociasmercao_quotas_rowid (rowid);
ALTER TABLE llx_sociasmercao_quotas ADD INDEX idx_sociasmercao_quotas_status (status);
-- we use the reference as unique reference to member rowid
ALTER TABLE llx_sociasmercao_quotas ADD UNIQUE(rowid);
-- END MODULEBUILDER INDEXES
