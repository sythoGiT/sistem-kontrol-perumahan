# Graph Report - sistem-kontrol-perumahan  (2026-08-03)

## Corpus Check
- 224 files · ~977,054 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 16 nodes · 15 edges · 4 communities (3 shown, 1 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0f9e3eb0`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- HppController.php
- Index.jsx
- ziggy.js

## God Nodes (most connected - your core abstractions)
1. `HppController` - 3 edges
2. `rupiah()` - 2 edges
3. `Index()` - 2 edges
4. `PAGE_SIZE_OPTIONS` - 1 edges
5. `Ziggy` - 1 edges

## Surprising Connections (you probably didn't know these)
- None detected - all connections are within the same source files.

## Import Cycles
- None detected.

## Communities (4 total, 1 thin omitted)

### Community 0 - "HppController.php"
Cohesion: 0.47
Nodes (3): App\Http\Controllers\Controller, Illuminate\Http\Request, HppController

### Community 1 - "Index.jsx"
Cohesion: 0.50
Nodes (3): Index(), PAGE_SIZE_OPTIONS, rupiah()

## Knowledge Gaps
- **2 isolated node(s):** `PAGE_SIZE_OPTIONS`, `Ziggy`
  These have ≤1 connection - possible missing edges or undocumented components.
- **1 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **What connects `PAGE_SIZE_OPTIONS`, `Ziggy` to the rest of the system?**
  _2 weakly-connected nodes found - possible documentation gaps or missing edges._