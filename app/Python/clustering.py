import sys
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler
import pymysql
from dotenv import load_dotenv
import os
import json
import warnings

# --- SETUP (Tidak Berubah) ---
warnings.simplefilter(action='ignore', category=FutureWarning)
load_dotenv(dotenv_path=os.path.join(os.path.dirname(__file__), '..', '..', '.env.py'))

def main(k):
    """Fungsi utama untuk menjalankan proses clustering."""
    conn = None
    try:
        # --- KONEKSI & PENGAMBILAN DATA (Tidak Berubah) ---
        conn = pymysql.connect(
            host=os.getenv("DB_HOST"),
            user=os.getenv("DB_USER"),
            password=os.getenv("DB_PASSWORD"),
            database=os.getenv("DB_NAME")
        )
        sql_query = "SELECT * FROM dataset_charging"
        df = pd.read_sql_query(sql_query, conn)

        if df.empty or len(df) < k:
            print(json.dumps({"status": "error", "message": "Data di database tidak cukup untuk analisis."}))
            return

        # --- PEMBERSIHAN DATA (Tidak Berubah) ---
        df['waktu_pengisian'] = pd.to_datetime(df['waktu_pengisian'], errors='coerce')
        df.dropna(subset=['waktu_pengisian'], inplace=True)

        if df.empty or len(df) < k:
             print(json.dumps({"status": "error", "message": "Data valid tidak cukup untuk dianalisis setelah pembersihan."}))
             return

        # --- PERSIAPAN & CLUSTERING (Tidak Berubah) ---
        df['jam_pengisian'] = df['waktu_pengisian'].dt.hour
        features = df[['durasi_pengisian', 'tingkat_pengisian', 'jam_pengisian']]
        scaler = StandardScaler()
        features_scaled = scaler.fit_transform(features)
        kmeans = KMeans(n_clusters=k, init='k-means++', n_init='auto', random_state=42)
        df['cluster'] = kmeans.fit_predict(features_scaled)
        
        # ====================================================================
        # --- PENDEKATAN BARU: MEMBUAT OUTPUT JSON SECARA EKSPLISIT ---
        # ====================================================================

        # 1. Membuat Ringkasan Cluster (Cluster Summary)
        cluster_summary = {}
        for cluster_id_numpy in sorted(df['cluster'].unique()):
            # Konversi tipe data NumPy ke tipe standar Python SEGERA
            cluster_id = int(cluster_id_numpy)
            cluster_data = df[df['cluster'] == cluster_id]
            
            avg_duration = float(cluster_data['durasi_pengisian'].mean())
            avg_level = float(cluster_data['tingkat_pengisian'].mean())
            common_hour = int(cluster_data['jam_pengisian'].mode()[0])
            
            if common_hour >= 5 and common_hour < 12: time_period = "pagi hari"
            elif common_hour >= 12 and common_hour < 18: time_period = "siang/sore hari"
            else: time_period = "malam/dini hari"
            
            if avg_duration < 60: recommendation = "Pola pengisian cepat, cocok untuk pemberhentian singkat."
            elif avg_duration < 180: recommendation = "Pola pengisian menengah, ideal untuk di tempat kerja atau area publik."
            else: recommendation = "Pola pengisian lama (overnight), paling efisien dilakukan di rumah."

            cluster_summary[cluster_id] = {
                'cluster_name': f"Pola Pengisian Cluster {cluster_id}",
                'count': int(cluster_data.shape[0]),
                'avg_duration': round(avg_duration, 2),
                'avg_level': round(avg_level, 2),
                'common_hour': common_hour,
                'interpretation': f"Pengguna di cluster ini rata-rata mengisi selama {avg_duration:.1f} Jam dengan tingkat {avg_level:.1f} kWh, umumnya pada {time_period}.",
                'recommendation': recommendation
            }

        # 2. Membuat Data Detail dengan Tipe Data yang Aman untuk JSON
        clustered_data_list = []
        for index, row in df.iterrows():
            clustered_data_list.append({
                # Konversi setiap nilai ke tipe data standar Python
                'waktu_pengisian': row['waktu_pengisian'].strftime('%Y-%m-%d %H:%M:%S'),
                'durasi_pengisian': float(row['durasi_pengisian']),
                'tingkat_pengisian': float(row['tingkat_pengisian']),
                'lokasi_pengisian': str(row['lokasi_pengisian']),
                'cluster': int(row['cluster'])
            })

        # 3. Gabungkan semua hasil yang sudah bersih ke dalam satu dictionary
        final_results = {
            'status': 'success',
            'cluster_summary': cluster_summary,
            'clustered_data': clustered_data_list
        }

        # Cetak output JSON yang dijamin valid
        print(json.dumps(final_results, indent=4))

    except Exception as e:
        print(json.dumps({"status": "error", "message": str(e)}))
    finally:
        if conn:
            conn.close()

if __name__ == "__main__":
    num_clusters = int(sys.argv[1]) if len(sys.argv) > 1 else 3
    main(num_clusters)