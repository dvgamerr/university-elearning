ระบบสอบและทำแบบทดสอบผ่านอินเตอรืเน็ต
- AOT -

## รันระบบ

```sh
kiri compose up -d --build
```

เปิด http://localhost:8091 ระบบใช้โค้ดใน `_old/` ผ่าน service `legacy`
และฐานข้อมูล MySQL ผ่าน service `db`

หลังแก้โค้ด ให้รัน `kiri compose up -d --build legacy` เพื่ออัปเดตเว็บ

## ฐานข้อมูล MySQL

การติดตั้งใหม่ใช้ MySQL 8.4 และโหลดข้อมูลเริ่มต้นจาก `_mysql50_e-learning.sql`
ส่วน volume จาก MySQL 5.7 ต้อง export แล้ว import ลง volume ใหม่ ตัว image
จะหยุดก่อนเปิดเซิร์ฟเวอร์เมื่อพบไฟล์ระบบของ MySQL 5.7

1. ใช้ Compose รุ่นเดิมที่รัน MySQL 5.7 หยุด `legacy` ก่อนสำรองข้อมูล
   เก็บ volume เดิมไว้ แล้ว export เฉพาะฐานข้อมูลแอป คำสั่งตัวอย่างใช้เชลล์ Bash

   ```sh
   kiri compose stop legacy
   kiri compose exec -T db sh -c 'mysqldump -uroot --password="$MYSQL_ROOT_PASSWORD" --lock-all-tables --set-gtid-purged=OFF --no-tablespaces --databases "$MYSQL_DATABASE"' > elearning-mysql57.sql
   ```

2. สร้าง volume ใหม่และเปิด MySQL 8.4 ชั่วคราว ตั้งค่า `MYSQL_ROOT_PASSWORD`,
   `MYSQL_DATABASE`, `MYSQL_USER` และ `MYSQL_PASSWORD` ให้ตรงกับ Compose แล้ว export ตัวแปรเหล่านี้
   รอให้ MySQL พร้อมก่อน import การใช้ image มาตรฐานในขั้นนี้จะเริ่มจากฐานข้อมูลว่าง

   ```sh
   export MYSQL_DATA_VOLUME=university-elearning_mysql84-data
   kiri volume create "$MYSQL_DATA_VOLUME"
   kiri run --rm -d --name elearning-mysql84-restore \
     --mount "type=volume,src=$MYSQL_DATA_VOLUME,dst=/var/lib/mysql" \
     -e MYSQL_ROOT_PASSWORD -e MYSQL_DATABASE -e MYSQL_USER -e MYSQL_PASSWORD mysql:8.4
   kiri exec -i elearning-mysql84-restore sh -c 'mysql -uroot --password="$MYSQL_ROOT_PASSWORD"' < elearning-mysql57.sql
   ```

3. ตรวจตาราง จำนวนแถว และบัญชีแอปในฐานที่ import แล้ว หยุด container ชั่วคราว ก่อนเปิด Compose
   ด้วย `MYSQL_DATA_VOLUME` ค่าเดิม

   ```sh
   kiri stop elearning-mysql84-restore
   kiri compose up -d --build
   ```

เก็บ dump และ volume 5.7 ไว้จนตรวจการทำงานก่อนเปิดให้เขียนข้อมูลอีกครั้ง
[MySQL Upgrade Paths](https://dev.mysql.com/doc/refman/8.4/en/upgrade-paths.html)
