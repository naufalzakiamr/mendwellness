import React, { useState } from "react";
import "./ReservasiForm.css";

const ReservasiForm = () => {
  const [formData, setFormData] = useState({
    nama: "",
    email: "",
    tanggal: "",
    waktu: "",
    keluhan: "",
  });

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    console.log("Data Reservasi:", formData);
    alert("Reservasi berhasil dikirim!");
    setFormData({
      nama: "",
      email: "",
      tanggal: "",
      waktu: "",
      keluhan: "",
    });
  };

  return (
    <div className="reservasi-container">
      <h2>Form Reservasi Fisioterapi</h2>
      <form onSubmit={handleSubmit} className="reservasi-form">
        <label>Nama Lengkap</label>
        <input
          type="text"
          name="nama"
          value={formData.nama}
          onChange={handleChange}
          required
        />

        <label>Email</label>
        <input
          type="email"
          name="email"
          value={formData.email}
          onChange={handleChange}
          required
        />

        <label>Tanggal Reservasi</label>
        <input
          type="date"
          name="tanggal"
          value={formData.tanggal}
          onChange={handleChange}
          required
        />

        <label>Waktu Reservasi</label>
        <input
          type="time"
          name="waktu"
          value={formData.waktu}
          onChange={handleChange}
          required
        />

        <label>Keluhan</label>
        <textarea
          name="keluhan"
          value={formData.keluhan}
          onChange={handleChange}
          placeholder="Tuliskan keluhan Anda..."
          rows="4"
        />

        <button type="submit" className="submit-btn">
          Kirim Reservasi
        </button>
      </form>
    </div>
  );
};

export default ReservasiForm;
// ... existing code ...

const [formData, setFormData] = useState({
  nama: '',
  nik: '',
  tanggalLahir: '',
  jenisKelamin: '',
  alamat: '',
  noTelepon: '',
  email: '',
  tanggalReservasi: '',
  waktuReservasi: '',
  layanan: '',
  dokter: '',
  keluhan: ''
});

// ... existing code ...

// Hapus atau comment out:
// - provinsiList
// - kotaKabupatenByProvinsi
// - handleProvinsiChange

// ... existing code in form ...

        <div className="form-group">
          <label>Alamat Lengkap *</label>
          <textarea
            name="alamat"
            value={formData.alamat}
            onChange={handleChange}
            required
            rows="3"
            placeholder="Masukkan alamat lengkap"
          />
        </div>

        <div className="form-row">
          <div className="form-group">
            <label>No. Telepon *</label>
            <input
              type="tel"
              name="noTelepon"
              value={formData.noTelepon}
              onChange={handleChange}
              required
              placeholder="08xxxxxxxxxx"
            />
          </div>

// ... rest of form ...// ... existing code ...

// Hapus atau comment out:
// - .form-group input.readonly-input
// - .form-group select:disabled
// - .form-group select option
// - .form-group select:disabled option

// ... rest of code ...