// Mesin kecil untuk activity diagram UML dengan swimlane (SVG).
// Node: {id, lane, row, dx?, type: start|end|action|decision, text: [baris...], w?}
// Edge: {from, to, label?, exit?: bottom|left|right|top, enter?: top|left|right|bottom, via?: [[x,y]...]}
function drawActivity({ title, subtitle, lanes, laneW = 400, rowH = 96, nodes, edges, notes = [], rows }) {
  const NS = 'http://www.w3.org/2000/svg';
  const C = { ink: '#2a1b10', line: '#6b4a2f', laneHead: '#fdefd6', laneBorder: '#e3c99f', action: '#fff3dc', actionBorder: '#c98a2f', dec: '#ffffff', muted: '#6e5d4e', lanes: ['#fffdf9', '#fff8ee'] };
  const top = 120, headH = 56, left = 40;
  const W = left * 2 + lanes.length * laneW;
  const H = top + headH + (rows + 1) * rowH + 70;
  const svg = document.getElementById('diagram');
  svg.setAttribute('width', W); svg.setAttribute('height', H); svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
  const el = (tag, a, p = svg) => { const e = document.createElementNS(NS, tag); for (const k in a) e.setAttribute(k, a[k]); p.appendChild(e); return e; };
  const txt = (x, y, s, a = {}, p = svg) => { const t = el('text', { x, y, 'text-anchor': 'middle', 'font-size': 14.5, fill: C.ink, ...a }, p); t.textContent = s; return t; };

  txt(left, 58, title, { 'text-anchor': 'start', 'font-size': 32, style: 'font-family: DM Serif Display, serif' });
  txt(left, 88, subtitle, { 'text-anchor': 'start', 'font-size': 15, fill: C.muted });

  // Swimlane
  lanes.forEach((name, i) => {
    const x = left + i * laneW;
    el('rect', { x, y: top, width: laneW, height: H - top - 40, fill: C.lanes[i % 2], stroke: C.laneBorder, 'stroke-width': 1.5 });
    el('rect', { x, y: top, width: laneW, height: headH, fill: C.laneHead, stroke: C.laneBorder, 'stroke-width': 1.5 });
    txt(x + laneW / 2, top + 35, name, { 'font-size': 18, 'font-weight': 600 });
  });

  const laneX = i => left + i * laneW + laneW / 2;
  const rowY = r => top + headH + rowH * 0.62 + r * rowH;
  const N = {};
  for (const n of nodes) {
    const x = laneX(n.lane) + (n.dx || 0), y = rowY(n.row);
    let w, h;
    if (n.type === 'start' || n.type === 'end') { w = h = 30; }
    else if (n.type === 'decision') { w = n.w || 220; h = 74; }
    else { w = n.w || laneW - 60; h = 28 + n.text.length * 18; }
    N[n.id] = { ...n, x, y, w, h };
  }
  const gLines = el('g', {}), gNodes = el('g', {});
  const port = (n, side) => {
    if (n.type === 'start' || n.type === 'end') {
      const r = 15; return { top: [n.x, n.y - r], bottom: [n.x, n.y + r], left: [n.x - r, n.y], right: [n.x + r, n.y] }[side];
    }
    return { top: [n.x, n.y - n.h / 2], bottom: [n.x, n.y + n.h / 2], left: [n.x - n.w / 2, n.y], right: [n.x + n.w / 2, n.y] }[side];
  };
  for (const e of edges) {
    const a = N[e.from], b = N[e.to];
    const exit = e.exit || 'bottom';
    const enter = e.enter || (exit === 'bottom' && b.y <= a.y ? 'left' : (exit === 'left' || exit === 'right') && Math.abs(a.y - b.y) < 2 ? (exit === 'left' ? 'right' : 'left') : 'top');
    const p0 = port(a, exit), p1 = port(b, enter);
    let pts;
    if (e.via) pts = [p0, ...e.via, p1];
    else if (exit === 'bottom' && enter === 'top') {
      if (Math.abs(p0[0] - p1[0]) < 1) pts = [p0, p1];
      else { const my = p0[1] + Math.min(26, (p1[1] - p0[1]) / 2); pts = [p0, [p0[0], my], [p1[0], my], p1]; }
    } else if ((exit === 'left' || exit === 'right') && enter === 'top') pts = [p0, [p1[0], p0[1]], p1];
    else if ((exit === 'left' || exit === 'right') && (enter === 'left' || enter === 'right')) {
      if (Math.abs(p0[1] - p1[1]) < 1) pts = [p0, p1];
      else { const mx = (p0[0] + p1[0]) / 2; pts = [p0, [mx, p0[1]], [mx, p1[1]], p1]; }
    } else pts = [p0, p1];
    el('path', { d: 'M' + pts.map(p => p.join(',')).join(' L'), fill: 'none', stroke: C.line, 'stroke-width': 1.7 }, gLines);
    // panah
    const [q, p] = [pts[pts.length - 2], pts[pts.length - 1]];
    const ang = Math.atan2(p[1] - q[1], p[0] - q[0]) * 180 / Math.PI;
    el('path', { d: 'M-11,-6 L0,0 L-11,6 Z', fill: C.line, transform: `translate(${p[0]},${p[1]}) rotate(${ang})` }, gLines);
    if (e.label) {
      // Guard: pada segmen vertikal ditaruh tepat di bawah titik keluar; pada segmen horizontal di tengah, di atas garis.
      const vertical = Math.abs(pts[0][0] - pts[1][0]) < 1;
      let lp = e.labelAt, dx = e.labelDx, dy = e.labelDy, anchor = e.labelAnchor;
      if (!lp) {
        if (vertical) { lp = pts[0]; dx ??= -9; dy ??= 18; anchor ??= 'end'; }
        else { lp = [(pts[0][0] + pts[1][0]) / 2, pts[0][1]]; dx ??= 0; dy ??= -8; anchor ??= 'middle'; }
      }
      const t = txt(lp[0] + (dx ?? 0), lp[1] + (dy ?? -8), `[${e.label}]`, { 'font-size': 13, 'font-style': 'italic', fill: C.muted, 'text-anchor': anchor ?? 'middle' }, gLines);
      const bb = t.getBBox();
      const bg = el('rect', { x: bb.x - 3, y: bb.y - 1, width: bb.width + 6, height: bb.height + 2, fill: '#fffaf3', rx: 3 }, gLines);
      gLines.insertBefore(bg, t);
    }
  }
  for (const id in N) {
    const n = N[id];
    if (n.type === 'start') el('circle', { cx: n.x, cy: n.y, r: 15, fill: C.ink }, gNodes);
    else if (n.type === 'end') { el('circle', { cx: n.x, cy: n.y, r: 16, fill: '#fff', stroke: C.ink, 'stroke-width': 2 }, gNodes); el('circle', { cx: n.x, cy: n.y, r: 10, fill: C.ink }, gNodes); }
    else if (n.type === 'decision') {
      el('path', { d: `M${n.x},${n.y - n.h / 2} L${n.x + n.w / 2},${n.y} L${n.x},${n.y + n.h / 2} L${n.x - n.w / 2},${n.y} Z`, fill: C.dec, stroke: C.actionBorder, 'stroke-width': 1.8 }, gNodes);
      n.text.forEach((s, i) => txt(n.x, n.y + 5 + (i - (n.text.length - 1) / 2) * 17, s, { 'font-size': 13.5, 'font-weight': 500 }, gNodes));
    } else {
      el('rect', { x: n.x - n.w / 2, y: n.y - n.h / 2, width: n.w, height: n.h, rx: 16, fill: n.hl ? '#e6eefb' : C.action, stroke: n.hl ? '#5b7fb5' : C.actionBorder, 'stroke-width': 1.6 }, gNodes);
      n.text.forEach((s, i) => txt(n.x, n.y + 5 + (i - (n.text.length - 1) / 2) * 18, s, { 'font-weight': i === 0 ? 500 : 400, 'font-size': i === 0 ? 14.5 : 13.5 }, gNodes));
    }
    if (n.status) {
      const t = txt(n.x + n.w / 2 - 6, n.y - n.h / 2 - 6, n.status, { 'font-size': 11.5, 'font-weight': 600, fill: '#7a4708', 'text-anchor': 'end' }, gNodes);
    }
  }
  for (const nt of notes) {
    const x = laneX(nt.lane) + (nt.dx || 0) - nt.w / 2, y = rowY(nt.row) - nt.h / 2;
    el('path', { d: `M${x},${y} H${x + nt.w - 16} L${x + nt.w},${y + 16} V${y + nt.h} H${x} Z`, fill: '#fffbe6', stroke: '#c9b26a', 'stroke-width': 1.3 }, gNodes);
    el('path', { d: `M${x + nt.w - 16},${y} V${y + 16} H${x + nt.w}`, fill: 'none', stroke: '#c9b26a', 'stroke-width': 1.3 }, gNodes);
    nt.text.forEach((s, i) => txt(x + 12, y + 22 + i * 17, s, { 'font-size': 12.5, 'text-anchor': 'start', fill: C.muted }, gNodes));
    if (nt.to) { const n = N[nt.to]; el('path', { d: `M${x + (nt.from === 'left' ? 0 : nt.w)},${y + nt.h / 2} L${n.x + (nt.from === 'left' ? n.w / 2 : -n.w / 2)},${n.y}`, stroke: '#c9b26a', 'stroke-dasharray': '5 4', fill: 'none' }, gNodes); }
  }
  // legenda
  const ly = H - 22;
  el('circle', { cx: left + 10, cy: ly - 5, r: 8, fill: C.ink }); txt(left + 26, ly, 'mulai', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  el('circle', { cx: left + 100, cy: ly - 5, r: 9, fill: '#fff', stroke: C.ink, 'stroke-width': 1.6 }); el('circle', { cx: left + 100, cy: ly - 5, r: 5, fill: C.ink }); txt(left + 116, ly, 'selesai', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  el('rect', { x: left + 190, y: ly - 15, width: 34, height: 20, rx: 8, fill: C.action, stroke: C.actionBorder }); txt(left + 232, ly, 'aktivitas', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  el('path', { d: `M${left + 320},${ly - 5} l12,-10 l12,10 l-12,10 Z`, fill: '#fff', stroke: C.actionBorder }); txt(left + 352, ly, 'keputusan  [guard] = kondisi', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  el('rect', { x: left + 570, y: ly - 15, width: 34, height: 20, rx: 8, fill: '#e6eefb', stroke: '#5b7fb5' }); txt(left + 612, ly, 'melibatkan Midtrans', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  txt(left + 780, ly, 'Label kecil di atas kotak = status pesanan/restoran setelah langkah itu', { 'text-anchor': 'start', 'font-size': 13, fill: C.muted });
  window.__ready = true;
}
