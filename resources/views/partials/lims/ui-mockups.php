<?php
/**
 * Reusable LIMS Interactive UI Mockup Renderers (HTML/CSS/SVG — Fictional Sample Data Only)
 */
function render_lims_report_mockup(): void {
    ?>
    <div class="rounded-3xl bg-white border border-[#DCE6F2] shadow-xl overflow-hidden">
      <div class="bg-[#0B192C] text-white px-6 py-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
          <span class="font-mono text-xs font-bold uppercase tracking-wider">Bilingual A4 PDF &amp; QR Verification (Sample)</span>
        </div>
        <div class="flex gap-1.5 text-[10px] font-mono font-bold">
          <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">VALID</span>
          <span class="px-2.5 py-0.5 rounded bg-amber-500/15 text-amber-300 border border-amber-400/20">SUPERSEDED</span>
          <span class="px-2.5 py-0.5 rounded bg-rose-500/15 text-rose-300 border border-rose-400/20">INVALID</span>
        </div>
      </div>

      <div class="p-6 sm:p-8 space-y-5 text-xs">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#DCE6F2] pb-4">
          <div>
            <div class="font-display font-black text-base text-[#0B192C]">DWARAGAA SAI DIAGNOSTICS • TIRUPUR</div>
            <div class="text-[#475569] mt-0.5">Sample Patient: <strong>R. Karthikeyan (Fictional Sample)</strong> • Age/Sex: 42 / M</div>
            <div class="font-mono text-[11px] text-[#0D9488] mt-0.5">Patient ID: DSD-2026-00419 (Sample) • Report v1.0</div>
          </div>
          <!-- Clean SVG QR Code Representation -->
          <div class="p-2 rounded-xl border border-[#DCE6F2] bg-[#F4F8FB] flex items-center gap-3">
            <svg class="w-12 h-12 text-[#0B192C]" viewBox="0 0 36 36" fill="currentColor" aria-label="Sample Verification QR">
              <rect x="2" y="2" width="10" height="10" rx="1.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="5" y="5" width="4" height="4"/>
              <rect x="24" y="2" width="10" height="10" rx="1.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="27" y="5" width="4" height="4"/>
              <rect x="2" y="24" width="10" height="10" rx="1.5" fill="none" stroke="currentColor" stroke-width="2"/><rect x="5" y="27" width="4" height="4"/>
              <rect x="15" y="4" width="3" height="3"/><rect x="15" y="10" width="6" height="3"/><rect x="15" y="16" width="4" height="4"/>
              <rect x="22" y="16" width="5" height="3"/><rect x="29" y="16" width="4" height="6"/><rect x="15" y="24" width="6" height="3"/>
              <rect x="24" y="24" width="4" height="4"/><rect x="30" y="28" width="4" height="4"/><rect x="18" y="30" width="4" height="4"/>
            </svg>
            <div class="text-[10px] font-mono">
              <div class="font-bold text-emerald-700">SHA-256 VERIFIED</div>
              <div class="text-[#475569]">9f86d0...a84c (Sample)</div>
            </div>
          </div>
        </div>

        <!-- Sample Bilingual Rows -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#DCE6F2] text-[10px] font-mono uppercase text-[#475569]">
                <th class="py-2 pr-3">Investigation (English / தமிழ்)</th>
                <th class="py-2 pr-3">Result</th>
                <th class="py-2 pr-3">Flag</th>
                <th class="py-2">Ref. Range</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#EEF3F9]">
              <tr>
                <td class="py-2.5 pr-3 font-medium text-[#0B192C]">Fasting Blood Glucose <span class="text-[#475569] block text-[11px]">உண்ணாவிரத இரத்த சர்க்கரை</span></td>
                <td class="py-2.5 pr-3 font-mono font-bold">94 mg/dL</td>
                <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono text-[10px] font-bold">NORMAL</span></td>
                <td class="py-2.5 font-mono text-[#475569]">70 – 100</td>
              </tr>
              <tr>
                <td class="py-2.5 pr-3 font-medium text-[#0B192C]">HbA1c (Glycated Hemoglobin) <span class="text-[#475569] block text-[11px]">கிளைகேட்டட் ஹீமோகுளோபின்</span></td>
                <td class="py-2.5 pr-3 font-mono font-bold">6.1 %</td>
                <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-mono text-[10px] font-bold">HIGH</span></td>
                <td class="py-2.5 font-mono text-[#475569]">4.0 – 5.6</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#DCE6F2] text-[11px] text-[#475569]">
          <span>Digital Signature: <strong>Authorized Pathologist (Sample)</strong></span>
          <span class="font-mono text-[#0D9488]">Embedded Fonts • Payment-Release Checked</span>
        </div>
      </div>
    </div>
    <?php
}

function render_lims_lj_chart(): void {
    ?>
    <div class="rounded-3xl bg-[#0B192C] text-white border border-white/15 p-6 sm:p-8 shadow-xl space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#06B6D4]">NABL-ORIENTED QC MONITOR (ILLUSTRATIVE SAMPLE)</span>
          <h3 class="font-display font-black text-xl text-white">Levey-Jennings Control Chart (±1, ±2, ±3 SD)</h3>
        </div>
        <span class="px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 font-mono text-[11px] font-bold">Westgard Active</span>
      </div>

      <!-- Crisp Inline SVG Levey-Jennings Chart -->
      <div class="rounded-2xl bg-[#071222] border border-white/10 p-4 overflow-x-auto">
        <svg viewBox="0 0 640 220" class="w-full min-w-[440px] h-auto" role="img" aria-label="Sample Levey-Jennings Quality Control Chart">
          <!-- Grid lines -->
          <line x1="50" y1="25" x2="620" y2="25" stroke="#EF4444" stroke-dasharray="4 4" stroke-width="1"/>
          <line x1="50" y1="53" x2="620" y2="53" stroke="#F59E0B" stroke-dasharray="4 4" stroke-width="1"/>
          <line x1="50" y1="81" x2="620" y2="81" stroke="#38BDF8" stroke-dasharray="3 3" stroke-width="1"/>
          <line x1="50" y1="110" x2="620" y2="110" stroke="#10B981" stroke-width="1.5"/>
          <line x1="50" y1="139" x2="620" y2="139" stroke="#38BDF8" stroke-dasharray="3 3" stroke-width="1"/>
          <line x1="50" y1="167" x2="620" y2="167" stroke="#F59E0B" stroke-dasharray="4 4" stroke-width="1"/>
          <line x1="50" y1="195" x2="620" y2="195" stroke="#EF4444" stroke-dasharray="4 4" stroke-width="1"/>

          <!-- SD Labels -->
          <text x="8" y="29" fill="#FCA5A5" font-size="10" font-family="monospace">+3SD</text>
          <text x="8" y="57" fill="#FCD34D" font-size="10" font-family="monospace">+2SD</text>
          <text x="8" y="85" fill="#7DD3FC" font-size="10" font-family="monospace">+1SD</text>
          <text x="8" y="114" fill="#6EE7B7" font-size="10" font-family="monospace">MEAN</text>
          <text x="8" y="143" fill="#7DD3FC" font-size="10" font-family="monospace">-1SD</text>
          <text x="8" y="171" fill="#FCD34D" font-size="10" font-family="monospace">-2SD</text>
          <text x="8" y="199" fill="#FCA5A5" font-size="10" font-family="monospace">-3SD</text>

          <!-- Trend Path -->
          <polyline fill="none" stroke="#06B6D4" stroke-width="2.5" points="80,115 130,98 180,124 230,90 280,108 330,132 380,48 430,112 480,104 530,118 580,102"/>
          <!-- Control Points -->
          <circle cx="80" cy="115" r="4" fill="#10B981"/><circle cx="130" cy="98" r="4" fill="#10B981"/>
          <circle cx="180" cy="124" r="4" fill="#10B981"/><circle cx="230" cy="90" r="4" fill="#10B981"/>
          <circle cx="280" cy="108" r="4" fill="#10B981"/><circle cx="330" cy="132" r="4" fill="#10B981"/>
          <circle cx="380" cy="48" r="5" fill="#F59E0B"/>
          <circle cx="430" cy="112" r="4" fill="#10B981"/><circle cx="480" cy="104" r="4" fill="#10B981"/>
          <circle cx="530" cy="118" r="4" fill="#10B981"/><circle cx="580" cy="102" r="4" fill="#10B981"/>
        </svg>
      </div>
      <p class="text-[11px] font-mono text-slate-300">
        Rule 1-2s warning triggers CAPA inspection; 1-3s / 2-2s / R-4s / 4-1s / 10x violations automatically hold patient result release until authorized review.
      </p>
    </div>
    <?php
}
