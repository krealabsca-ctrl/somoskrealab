export default function HeroVisual() {
  return (
<svg className="hv-svg" viewBox="0 0 500 500" aria-hidden="true" focusable="false">
<defs>
<radialGradient id="hvGlow" cx="50%" cy="50%" r="50%"><stop offset="0%" stopColor="#36D0F6" stopOpacity=".55"/><stop offset="55%" stopColor="#1D8BD1" stopOpacity=".16"/><stop offset="100%" stopColor="#040A14" stopOpacity="0"/></radialGradient>
<linearGradient id="hvTop" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stopColor="#9BEBFF"/><stop offset="100%" stopColor="#36D0F6"/></linearGradient>
<linearGradient id="hvLeft" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stopColor="#1D8BD1"/><stop offset="100%" stopColor="#0B3A66"/></linearGradient>
<linearGradient id="hvRight" x1="1" y1="0" x2="0" y2="1"><stop offset="0%" stopColor="#36D0F6"/><stop offset="100%" stopColor="#0E5FA0"/></linearGradient>
<filter id="hvBlur" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="9"/></filter>
</defs>
<circle cx="250" cy="250" r="240" fill="url(#hvGlow)"/>
<g className="hv-spin"><polygon points="250,35 436,142.5 436,357.5 250,465 64,357.5 64,142.5" fill="none" stroke="#36D0F6" strokeOpacity=".35" strokeWidth="1.5"/></g>
<g className="hv-spin-rev"><polygon points="250,95 384,172.5 384,327.5 250,405 116,327.5 116,172.5" fill="none" stroke="#1D8BD1" strokeOpacity=".7" strokeWidth="1.2" strokeDasharray="5 7"/></g>
<g stroke="#36D0F6" strokeOpacity=".4" strokeWidth="1">
<line x1="250" y1="35" x2="250" y2="170"/><line x1="436" y1="142.5" x2="319" y2="210"/><line x1="436" y1="357.5" x2="319" y2="290"/><line x1="250" y1="465" x2="250" y2="330"/><line x1="64" y1="357.5" x2="181" y2="290"/><line x1="64" y1="142.5" x2="181" y2="210"/>
</g>
<g fill="#7BE3FB" className="hv-pulse"><circle cx="250" cy="35" r="5"/><circle cx="436" cy="142.5" r="5"/><circle cx="436" cy="357.5" r="5"/><circle cx="250" cy="465" r="5"/><circle cx="64" cy="357.5" r="5"/><circle cx="64" cy="142.5" r="5"/></g>
<g className="hv-spin-fast"><circle cx="250" cy="250" r="185" fill="none" stroke="#36D0F6" strokeOpacity=".2" strokeDasharray="2 8"/><circle cx="435" cy="250" r="7" fill="#36D0F6"/><circle cx="65" cy="250" r="4" fill="#9BEBFF"/></g>
<g className="hv-float">
<polygon points="250,170 319,210 319,290 250,330 181,290 181,210" fill="#36D0F6" opacity=".55" filter="url(#hvBlur)"/>
<polygon points="250,170 319,210 250,250 181,210" fill="url(#hvTop)"/>
<polygon points="181,210 250,250 250,330 181,290" fill="url(#hvLeft)"/>
<polygon points="250,250 319,210 319,290 250,330" fill="url(#hvRight)"/>
<polygon points="250,170 319,210 319,290 250,330 181,290 181,210" fill="none" stroke="#fff" strokeOpacity=".35" strokeWidth="1.2"/>
<polygon points="250,118 265,127 265,145 250,154 235,145 235,127" fill="#9BEBFF" stroke="#fff" strokeOpacity=".8"/>
</g>
<g className="hv-chip d1"><rect x="40" y="70" width="86" height="32" rx="16" fill="#071426" fillOpacity=".85" stroke="#36D0F6" strokeOpacity=".55"/><text x="83" y="90" textAnchor="middle" fontSize="12" letterSpacing="1.5" fill="#EAF3FB" fontFamily="JetBrains Mono, monospace">BRAND</text></g>
<g className="hv-chip d2"><rect x="362" y="48" width="70" height="32" rx="16" fill="#071426" fillOpacity=".85" stroke="#36D0F6" strokeOpacity=".55"/><text x="397" y="68" textAnchor="middle" fontSize="12" letterSpacing="1.5" fill="#EAF3FB" fontFamily="JetBrains Mono, monospace">WEB</text></g>
<g className="hv-chip d3"><rect x="380" y="410" width="60" height="32" rx="16" fill="#071426" fillOpacity=".85" stroke="#36D0F6" strokeOpacity=".55"/><text x="410" y="430" textAnchor="middle" fontSize="12" letterSpacing="1.5" fill="#EAF3FB" fontFamily="JetBrains Mono, monospace">3D</text></g>
<g className="hv-chip d4"><rect x="30" y="392" width="72" height="32" rx="16" fill="#071426" fillOpacity=".85" stroke="#36D0F6" strokeOpacity=".55"/><text x="66" y="412" textAnchor="middle" fontSize="12" letterSpacing="1.5" fill="#EAF3FB" fontFamily="JetBrains Mono, monospace">APPS</text></g>
</svg>

  );
}
