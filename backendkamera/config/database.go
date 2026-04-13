package config

import (
	"log"

	"gorm.io/driver/mysql"
	"gorm.io/gorm"
)

// DB adalah variabel global agar bisa dipanggil dari file lain
var DB *gorm.DB

func ConnectDB() {
	// Ini adalah kunci masuk ke database db_penyewaan_kamera di phpMyAdmin
	// Format: "username:password@tcp(host:port)/nama_database"
	dsn := "root:@tcp(127.0.0.1:3306)/db_penyewaan_kamera?charset=utf8mb4&parseTime=True&loc=Local"

	database, err := gorm.Open(mysql.Open(dsn), &gorm.Config{})
	if err != nil {
		log.Fatal("Aduh! Gagal koneksi ke database: ", err)
	}

	DB = database
	log.Println("Hore! Berhasil terhubung ke db_penyewaan_kamera 🚀")
}
