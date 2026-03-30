# E-Arsip SMT REST API

Dokumentasi ini menyiapkan collection Postman untuk microservice SMT yang menjadi salah satu sumber data E-Arsip ERP.

## File

- `e-arsip-smt.postman_collection.json`
- `e-arsip-smt.local.postman_environment.json`

## Endpoint yang didokumentasikan

- `GET /erp/e-arsip/search-data`
- `GET /erp/e-arsip/directory-data`
- `GET /erp/e-arsip/form-data`
- `GET /erp/e-arsip/documents/{id}/data`
- `POST /erp/e-arsip/documents`
- `POST /erp/e-arsip/documents/{id}`
- `DELETE /erp/e-arsip/documents/{id}`
- `GET /erp/e-arsip/{id}/preview`
- `GET /erp/e-arsip/{id}/download`

## Perbedaan utama dibanding RNB

- Model sumber: `Datasmt`
- Identitas kelompok: `kd_jenis`, `kd_sub_jenis`
- Nomor dokumen: `kode_smt`
- File upload memakai field `dokumen`, bukan `eviden`
- ID dari ERP biasanya berbentuk `smt:{id}`

## Cara pakai

1. Import collection dan environment.
2. Pilih environment `E-Arsip SMT Local`.
3. Isi `erp_shared_secret`.
4. Pastikan `erp_domain` sesuai `ERP_ALLOWED_DOMAIN`.
5. Sesuaikan `base_url` bila host lokal Anda berbeda.
6. Jalankan request.

## Catatan payload

- `kd_sub_jenis` harus cocok dengan `kd_jenis`
- `kode_smt` harus valid terhadap master SMT, kecuali `kode_smt_is_manual=true`
- File yang diizinkan: `pdf`, `doc`, `docx`, `jpg`, `jpeg`, `png`
