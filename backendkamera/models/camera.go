package models

// Struct Camera ini adalah "cermin" dari tabel cameras di Navicat/phpMyAdmin
type Camera struct {
	IdKamera         int    `gorm:"primaryKey;column:id_kamera" json:"id_kamera"`
	NamaKamera       string `gorm:"column:nama_kamera" json:"nama_kamera"`
	Merk             string `gorm:"column:merk" json:"merk"`
	Kategori         string `gorm:"column:kategori" json:"kategori"`
	HargaSewaPerHari int    `gorm:"column:harga_sewa_per_hari" json:"harga_sewa_per_hari"`
	Deskripsi        string `gorm:"column:deskripsi" json:"deskripsi"`
	FotoKamera       string `gorm:"column:foto_kamera" json:"foto_kamera"`
	StatusUnit       string `gorm:"column:status_unit" json:"status_unit"`
}
