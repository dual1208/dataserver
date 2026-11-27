DROP EVENT IF EXISTS purgeOldKeys;
DROP EVENT IF EXISTS purgeStorageUploadQueue;

delimiter |

CREATE EVENT purgeOldKeys
    ON SCHEDULE
        EVERY 1 DAY
    DO
        BEGIN
            -- lastUsed is '0000-00-00 00:00:00' for keys that were never used, so compare the later
            -- of dateAdded and lastUsed to avoid deleting new, not-yet-used keys
            DELETE FROM `keys` WHERE GREATEST(dateAdded, lastUsed) < NOW() - INTERVAL 2 YEAR;
            DELETE FROM keyAccessLog WHERE timestamp < NOW() - INTERVAL 2 YEAR;
        END |

CREATE EVENT purgeStorageUploadQueue
    ON SCHEDULE
        EVERY 1 DAY
    DO
        BEGIN
            DELETE FROM storageUploadQueue WHERE time < NOW() - INTERVAL 1 DAY;
        END |

delimiter ;
