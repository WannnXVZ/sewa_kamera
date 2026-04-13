package main

import (
	"backend-kamera/config" // Memanggil folder config (pastikan namanya backendkamera tanpa spasi/strip)

	"github.com/gin-gonic/gin"
)

func main() {
	// 1. Menyalakan koneksi ke database phpMyAdmin
	config.ConnectDB()

	// 2. Membuat router (mesin API) menggunakan Gin
	r := gin.Default()

	// 3. Membuat jalur tes sederhana
	r.GET("/tes", func(c *gin.Context) {
		c.JSON(200, gin.H{
			"status": "Sukses",
			"pesan":  "Halo Front-End! API Server Kamera 88 Berjalan Lancar 📸",
		})
	})

	// 4. Menyalakan server di port 8080
	r.Run(":8080")
}
