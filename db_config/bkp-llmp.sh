#!/bin/bash
current_time=$(date "+%Y.%m.%d-%H.%M.%S")
filename="llmp"
db="llmp_dev"
mysqldump -p --routines $db > $filename.$current_time


