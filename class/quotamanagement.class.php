<?php
/* Copyright (C) 2017  Laurent Destailleur <eldy@users.sourceforge.net>
 * Copyright (C) 2019 Pixelada S. Coop. And. <info(at)pixelada(dot)org>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * \file        /class/quotamanagement.class.php
 * \ingroup     sociasmercao
 * \brief       class managing quotas of adherents, and status upgrading, etc.
 */

// Put here all includes required by your class file
//require_once DOL_DOCUMENT_ROOT . '/core/class/commonobject.class.php';
//require_once DOL_DOCUMENT_ROOT . '/societe/class/societe.class.php';
//require_once DOL_DOCUMENT_ROOT . '/product/class/product.class.php';
require_once DOL_DOCUMENT_ROOT . '/sociasmercao/class/quota.class.php';
require_once DOL_DOCUMENT_ROOT . '/sociasmercao/class/modadherents.class.php';

/**
 * Class for Quotas
 */
class QuotaManagement
{
    public $date_last_quota;
    
	/**
	 * Constructor
	 *
	 * 
	 */
	public function __construct()
	{
		global $conf, $langs, $user, $db;
        $this->date_last_quota = NULL;
	}
    
	/**
	 * Function for upgrading quota type of adherent
	 * @param modAdherent, my adherent modified class
	 *
	 * @return	int			0 if OK, <>0 if KO (this function is used also by cron so only 0 is OK)
	 */
	public function upgradingQuota($myModAdherent)
	{
		global $conf, $langs, $user, $db;

        if($myModAdherent->ref && ($myModAdherent->quota_freq || $myModAdherent->quota))
        {
            $myQuota = new quota($db);

            $result = $myQuota->fetchLast(NULL, $id);

            if(!$result) //no found //adherent already has no quota, creating first
            {

                if(!$myModAdherent->date_last_quota)
                {
                    $this->date_last_quota = date("Y-m-d H:i:s");
                    $myModAdherent->date_last_quota = $this->date_last_quota;
                }
                $myQuota->date_payment = $myModAdherent->date_last_quota;
                
                if($quota_freq)
                    $myQuota->quota_freq = $quota_freq;
                else
                    $myQuota->quota_freq = $myModAdherent->quota_freq;

                if($quota)
                    $myQuota->quota = $quota;
                else
                    $myQuota->quota = $myModAdherent->quota;
                //misc
                $myQuota->ref = $myModAdherent->ref;
                
                $myQuota->create($user);
            }
            else //if last quota found //TODO
            {


            }
        }
        
		return $error;
	}
    
	/**
	 * Action executed by scheduler
	 * CAN BE A CRON TASK. In such a case, paramerts come from the schedule job setup field 'Parameters'
	 *
	 * @return	int			0 if OK, <>0 if KO (this function is used also by cron so only 0 is OK)
	 */
	//public function doScheduledJob($param1, $param2, ...)
	public function doScheduledJob()
	{
		//executed every day
		global $conf, $langs;
		$error = 0;
		if($conf->global->cronJobQuota && $conf->global->cronJobQuotaLastDate) //if configured
		{
			$error = 1;
			if(date('m') > date('m',strtotime($conf->global->cronJobQuotaLastDate))) //if today is new month respect last
			{
               	dol_syslog(__METHOD__, LOG_DEBUG);
     
                $error = 2;
            }                
        }
		return $error;
	}
}
