<x-app-layout>
    <script>
        function printReport() {
            // Mengambil area konten yang ingin dicetak
            const printContents = document.getElementById('printableArea').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = `
                <html>
                    <head>
                        <title>Laporan Operasional - ${new Date().toLocaleDateString('id-ID')}</title>
                        <style>
                            body { font-family: sans-serif; padding: 20px; }
                            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                            th { background-color: #f8fafc; }
                            .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
                        </style>
                    </head>
                    <body>
                        <div class="print-header">
                            <h2>LSP AIRLINES - LAPORAN OPERASIONAL HARIAN</h2>
                            <p>Tanggal Cetak: ${new Date().toLocaleString('id-ID')}</p>
                        </div>
                        ${printContents}
                    </body>
                </html>
            `;
            
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // Reload untuk mengembalikan event listener JS
        }
    </script>

    <div style="background-color: #f0f2f5; min-height: 100vh; padding-bottom: 50px;">
        <div style="background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 100%); padding: 25px 0; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 24px; font-weight: 800; margin: 0;">COMMAND CENTER: OPERASIONAL</h2>
                    <p style="font-size: 14px; opacity: 0.8; margin-top: 5px;">
                        {{ now()->translatedFormat('l, d F Y') }} | <span id="jam" style="font-family: monospace; font-weight: bold;">{{ date('H:i:s') }}</span>
                    </p>
                </div>
                <button onclick="printReport()" style="background: #ffffff; color: #1e3a8a; border: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    CETAK LAPORAN HARI INI
                </button>
            </div>
        </div>

        <div id="printableArea" style="max-width: 1200px; margin: 20px auto; padding: 0 20px;">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 25px;">
                <div style="background: white; padding: 25px; border-radius: 15px; border-left: 6px solid #2563eb; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <p style="font-size: 12px; color: #64748b; font-weight: bold; text-transform: uppercase;">Total Penumpang Aktif</p>
                    <h3 style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 5px 0;">3,120 <span style="font-size: 14px; color: #10b981;">Pax</span></h3>
                </div>
                <div style="background: white; padding: 25px; border-radius: 15px; border-left: 6px solid #10b981; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <p style="font-size: 12px; color: #64748b; font-weight: bold; text-transform: uppercase;">Penerbangan Selesai</p>
                    <h3 style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 5px 0;">12 <span style="font-size: 14px; color: #64748b;">Flights</span></h3>
                </div>
                <div style="background: white; padding: 25px; border-radius: 15px; border-left: 6px solid #f59e0b; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <p style="font-size: 12px; color: #64748b; font-weight: bold; text-transform: uppercase;">Penerbangan Tertunda</p>
                    <h3 style="font-size: 28px; font-weight: 800; color: #1e293b; margin: 5px 0;">2 <span style="font-size: 14px; color: #ef4444;">Delayed</span></h3>
                </div>
            </div>

            <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                <div style="padding: 20px 25px; border-bottom: 1px solid #f1f5f9; background: #fafafa;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #1e3a8a;">MANIFEST KEBERANGKATAN & KEDATANGAN</h3>
                </div>
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background: #f8fafc; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                        <tr>
                            <th style="padding: 18px 25px;">No. Penerbangan</th>
                            <th style="padding: 18px 25px;">Rute Pesawat</th>
                            <th style="padding: 18px 25px; text-align: center;">Penumpang</th>
                            <th style="padding: 18px 25px;">Departure</th>
                            <th style="padding: 18px 25px;">Arrival (EST)</th>
                            <th style="padding: 18px 25px;">Status</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 14px; color: #334155;">
                        <tr style="border-top: 1px solid #f1f5f9; transition: 0.2s; background: white;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 18px 25px; font-weight: bold; color: #2563eb;">LSP-001</td>
                            <td style="padding: 18px 25px;">Jakarta (CGK) &rarr; Bali (DPS)</td>
                            <td style="padding: 18px 25px; text-align: center;">180 / 180</td>
                            <td style="padding: 18px 25px; color: #059669; font-weight: 600;">07:00 WIB</td>
                            <td style="padding: 18px 25px;">09:50 WIB</td>
                            <td style="padding: 18px 25px;"><span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">LANDED</span></td>
                        </tr>
                        <tr style="border-top: 1px solid #f1f5f9; transition: 0.2s; background: white;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 18px 25px; font-weight: bold; color: #2563eb;">LSP-002</td>
                            <td style="padding: 18px 25px;">Jakarta (CGK) &rarr; Surabaya (SUB)</td>
                            <td style="padding: 18px 25px; text-align: center;">155 / 160</td>
                            <td style="padding: 18px 25px; color: #2563eb; font-weight: 600;">09:15 WIB</td>
                            <td style="padding: 18px 25px;">10:30 WIB</td>
                            <td style="padding: 18px 25px;"><span style="background: #fef9c3; color: #854d0e; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">AIRBORNE</span></td>
                        </tr>
                        <tr style="border-top: 1px solid #f1f5f9; transition: 0.2s; background: white;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 18px 25px; font-weight: bold; color: #2563eb;">LSP-003</td>
                            <td style="padding: 18px 25px;">Jakarta (CGK) &rarr; Singapore (SIN)</td>
                            <td style="padding: 18px 25px; text-align: center;">140 / 180</td>
                            <td style="padding: 18px 25px; color: #64748b; font-weight: 600;">14:00 WIB</td>
                            <td style="padding: 18px 25px;">16:45 WIB</td>
                            <td style="padding: 18px 25px;"><span style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">SCHEDULED</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        setInterval(() => {
            const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            document.getElementById('jam').innerText = new Date().toLocaleTimeString('id-ID', options);
        }, 1000);
    </script>
</x-app-layout>