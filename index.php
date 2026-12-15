<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CI/CD y Flujo Colaborativo en GitHub — Guía Enterprise</title>
  <link rel="icon" type="image/png" href="undc.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#eff6ff',
              100: '#dbeafe',
              500: '#3b82f6',
              600: '#2563eb',
              700: '#1d4ed8',
              900: '#1e3a8a',
            }
          }
        }
      }
    };
  </script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased selection:bg-brand-500 selection:text-white">

  <!-- Barra de navegación -->
  <header class="sticky top-0 z-40 border-b border-slate-800 bg-slate-950/85 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
      <div class="flex items-center gap-3">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-600 font-mono text-sm font-bold text-white shadow-lg shadow-brand-600/25">
          CI/CD
        </span>
        <div>
          <p class="text-sm font-semibold tracking-tight text-white">Ingeniería de Entrega Continua</p>
          <p class="text-xs text-slate-400">GitHub Colaborativo a Escala</p>
        </div>
      </div>

      <nav class="hidden items-center gap-6 text-sm font-medium text-slate-300 md:flex">
        <a href="#cicd" class="hover:text-white transition">¿Qué es CI/CD?</a>
        <a href="#flujo" class="hover:text-white transition">Flujo Real</a>
        <a href="#ventajas" class="hover:text-white transition">Ventajas</a>
        <a href="#errores" class="hover:text-white transition">Errores y Soluciones</a>
      </nav>

      <button
        id="btn-simulador"
        type="button"
        class="rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-500 transition cursor-pointer"
      >
        Simular Pipeline
      </button>
    </div>
  </header>

  <!-- Hero -->
  <section class="relative overflow-hidden border-b border-slate-800/80 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      <div class="max-w-3xl">
        <span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/10 px-3 py-1 text-xs font-medium text-brand-300">
          <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
          Estándares de desarrollo en equipos distribuidos
        </span>
        <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
          CI/CD y trabajo colaborativo en GitHub en entornos de gran escala
        </h1>
        <p class="mt-5 text-base leading-relaxed text-slate-300 sm:text-lg">
          Cuando decenas o cientos de personas contribuyen al mismo repositorio, la coordinación manual falla.
          Combinar ramas protegidas, revisiones estructuradas y pipelines automatizados permite integrar cambios
          con seguridad, trazabilidad y rapidez.
        </p>

        <!-- Simulador rápido de pipeline -->
        <div id="pipeline-box" class="mt-8 rounded-xl border border-slate-800 bg-slate-900/90 p-4 shadow-xl">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3">
            <span class="font-mono text-xs text-slate-400">workflow: <strong class="text-slate-200">enterprise-ci-cd.yml</strong></span>
            <span id="pipeline-status" class="rounded-full bg-slate-800 px-2.5 py-0.5 font-mono text-xs text-slate-300">
              Listo para ejecutar
            </span>
          </div>
          <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
            <div data-stage="0" class="stage-card rounded-lg border border-slate-800 bg-slate-950/80 p-3 transition">
              <p class="font-mono text-[11px] text-slate-400">01 · BUILD</p>
              <p class="mt-1 text-sm font-semibold text-white">Compilación</p>
              <p class="stage-msg mt-1 text-xs text-slate-400">En espera</p>
            </div>
            <div data-stage="1" class="stage-card rounded-lg border border-slate-800 bg-slate-950/80 p-3 transition">
              <p class="font-mono text-[11px] text-slate-400">02 · TEST</p>
              <p class="mt-1 text-sm font-semibold text-white">Pruebas & Lint</p>
              <p class="stage-msg mt-1 text-xs text-slate-400">En espera</p>
            </div>
            <div data-stage="2" class="stage-card rounded-lg border border-slate-800 bg-slate-950/80 p-3 transition">
              <p class="font-mono text-[11px] text-slate-400">03 · SEC</p>
              <p class="mt-1 text-sm font-semibold text-white">Análisis SAST</p>
              <p class="stage-msg mt-1 text-xs text-slate-400">En espera</p>
            </div>
            <div data-stage="3" class="stage-card rounded-lg border border-slate-800 bg-slate-950/80 p-3 transition">
              <p class="font-mono text-[11px] text-slate-400">04 · DEPLOY</p>
              <p class="mt-1 text-sm font-semibold text-white">Staging / Prod</p>
              <p class="stage-msg mt-1 text-xs text-slate-400">En espera</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Qué es CI/CD -->
  <section id="cicd" class="border-b border-slate-800 py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      <div class="max-w-2xl">
        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">¿Qué es CI/CD?</h2>
        <p class="mt-3 text-slate-300">
          Es un conjunto de prácticas y automatizaciones que conectan el código fuente con los entornos de ejecución
          de forma repetible, auditable y sin intervención manual propensa a errores.
        </p>
      </div>

      <div class="mt-8 grid gap-6 md:grid-cols-3">
        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-6">
          <span class="font-mono text-xs font-semibold uppercase tracking-wider text-brand-400">Continuous Integration</span>
          <h3 class="mt-2 text-lg font-bold text-white">Integración Continua (CI)</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-300">
            Cada cambio subido a GitHub dispara compilaciones, pruebas unitarias, linters y escaneos de seguridad
            para detectar incompatibilidades o fallos en minutos, no semanas después.
          </p>
        </article>

        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-6">
          <span class="font-mono text-xs font-semibold uppercase tracking-wider text-emerald-400">Continuous Delivery</span>
          <h3 class="mt-2 text-lg font-bold text-white">Entrega Continua</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-300">
            Garantiza que el artefacto generado (imagen, paquete o build) quede siempre validado y listo para ser
            promovido a QA, UAT o producción tras una aprobación formal.
          </p>
        </article>

        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-6">
          <span class="font-mono text-xs font-semibold uppercase tracking-wider text-amber-400">Continuous Deployment</span>
          <h3 class="mt-2 text-lg font-bold text-white">Despliegue Continuo</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-300">
            Lleva automáticamente a producción todo cambio que supere todas las verificaciones automatizadas,
            apoyándose en estrategias como canary releases, feature flags y rollback rápido.
          </p>
        </article>
      </div>
    </div>
  </section>

  <!-- Flujo colaborativo real en empresa grande -->
  <section id="flujo" class="border-b border-slate-800 bg-slate-900/30 py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div class="max-w-2xl">
          <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
            Flujo colaborativo real en GitHub (escala corporativa)
          </h2>
          <p class="mt-3 text-slate-300">
            Selecciona cada etapa para ver cómo trabajan juntos desarrolladores, revisores técnicos, QA y pipelines
            sin pisarse entre células o equipos.
          </p>
        </div>
      </div>

      <!-- Pestañas interactivas del flujo -->
      <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Etapas del flujo GitHub">
        <button data-tab="0" class="flow-tab rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition cursor-pointer">
          1. Rama desde Main/Develop
        </button>
        <button data-tab="1" class="flow-tab rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 transition cursor-pointer">
          2. Commits y CI en PR
        </button>
        <button data-tab="2" class="flow-tab rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 transition cursor-pointer">
          3. Code Review y CODEOWNERS
        </button>
        <button data-tab="3" class="flow-tab rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 transition cursor-pointer">
          4. Merge y Release / Entornos
        </button>
      </div>

      <!-- Panel de detalle -->
      <div id="flow-detail" class="mt-5 rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
        <div class="flex flex-col justify-between gap-6 lg:flex-row">
          <div class="max-w-2xl">
            <span id="flow-badge" class="inline-block rounded-md bg-brand-500/15 px-2.5 py-1 font-mono text-xs font-semibold text-brand-300">
              PASO 01 · AISLAMIENTO DE CAMBIOS
            </span>
            <h3 id="flow-title" class="mt-3 text-xl font-bold text-white">
              Creación de rama corta vinculada a ticket/tarea
            </h3>
            <p id="flow-desc" class="mt-2.5 text-sm leading-relaxed text-slate-300 sm:text-base">
              Nadie commitea directo en la rama principal. Cada tarea parte de la rama base actualizada y sigue
              una convención clara (por ejemplo <code class="rounded bg-slate-800 px-1.5 py-0.5 text-brand-300">feat/HU-1042-validar-iban</code>
              o <code class="rounded bg-slate-800 px-1.5 py-0.5 text-brand-300">fix/INC-889-timeout-auth</code>) para rastrear
              el origen de cada cambio.
            </p>
          </div>

          <div class="w-full rounded-xl border border-slate-800 bg-slate-950 p-4 lg:w-96">
            <p class="font-mono text-xs font-semibold text-slate-400">COMANDOS TÍPICOS</p>
            <pre id="flow-code" class="mt-2 overflow-x-auto font-mono text-xs leading-relaxed text-emerald-300"><code>git checkout main
git pull origin main
git checkout -b feat/HU-1042-validar-iban</code></pre>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Ventajas -->
  <section id="ventajas" class="border-b border-slate-800 py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
        Ventajas clave en equipos grandes
      </h2>
      <p class="mt-2 max-w-2xl text-slate-300">
        Impacto directo en calidad técnica, velocidad de entrega y gobernanza cuando participan múltiples squads.
      </p>

      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Detección temprana de fallos</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            Los tests y linters corren en cada Pull Request antes de mezclar código, evitando romper la rama compartida.
          </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Conocimiento compartido y calidad</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            La revisión entre pares eleva el estándar de diseño, legibilidad y cobertura sin depender de un solo perfil senior.
          </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Trazabilidad y auditoría</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            Cada despliegue queda ligado a un commit, PR, aprobaciones y ejecución de pipeline —esencial en proyectos regulados.
          </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Despliegues predecibles</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            Al automatizar compilación y despliegue, se eliminan pasos manuales "en la máquina de alguien" entre entornos.
          </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Mayor frecuencia con menor riesgo</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            Entregas pequeñas y frecuentes reducen el tamaño de los cambios y facilitan aislar o revertir un problema.
          </p>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-5">
          <h3 class="font-semibold text-white">Incorporación ágil de personas</h3>
          <p class="mt-1.5 text-sm text-slate-300">
            Las reglas de repositorio y plantillas de PR guían a nuevos integrantes desde el primer día.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Errores más comunes y una solución por cada error -->
  <section id="errores" class="py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
          <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
            Errores más comunes y cómo solucionarlos
          </h2>
          <p class="mt-2 max-w-2xl text-slate-300">
            Cada error incluye <strong>una solución concreta y accionable</strong>. Filtra por categoría para enfocarte.
          </p>
        </div>

        <div class="flex flex-wrap gap-2">
          <button data-filter="all" class="filter-btn rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">
            Todos (6)
          </button>
          <button data-filter="git" class="filter-btn rounded-lg border border-slate-800 bg-slate-900 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800 cursor-pointer">
            Git & PRs
          </button>
          <button data-filter="cicd" class="filter-btn rounded-lg border border-slate-800 bg-slate-900 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800 cursor-pointer">
            Pipelines & Entornos
          </button>
        </div>
      </div>

      <div id="errors-grid" class="mt-8 grid gap-6 md:grid-cols-2">
        <!-- Error 1 -->
        <article data-category="git" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 01 · GIT & PRS
            </span>
            <span class="font-mono text-xs text-slate-400">Ramas eternas</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Mantener ramas feature abiertas durante semanas con cientos de archivos modificados
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Genera conflictos de merge gigantescos, retrasa el feedback y oculta incompatibilidades con el trabajo de otros equipos.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Divide el trabajo en entregas pequeñas y verticales (PRs cortos de pocos cientos de líneas), sincroniza a diario
              con <code class="rounded bg-slate-900 px-1.5 py-0.5 text-emerald-300">rebase</code> o merge desde la rama base y usa feature flags si la funcionalidad aún no se expone al usuario.
            </p>
          </div>
        </article>

        <!-- Error 2 -->
        <article data-category="git" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 02 · GIT & PRS
            </span>
            <span class="font-mono text-xs text-slate-400">Historia sucia</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Hacer force-push sin precaución o mezclar commits de prueba/conflictos sin criterio
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Sobrescribir ramas compartidas puede borrar trabajo de compañeros o romper PRs en curso.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Protege las ramas principales en GitHub (prohibiendo force-push), usa
              <code class="rounded bg-slate-900 px-1.5 py-0.5 text-emerald-300">git push --force-with-lease</code> únicamente en tu rama personal y aplica
              <em>Squash and merge</em> cuando convenga un historial limpio por tarea.
            </p>
          </div>
        </article>

        <!-- Error 3 -->
        <article data-category="git" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 03 · GIT & PRS
            </span>
            <span class="font-mono text-xs text-slate-400">Cuello de botella</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Pull Requests sin contexto ni revisores asignados que esperan días
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Los revisores adivinan el propósito del cambio y las PRs se acumulan, frenando el flujo del equipo.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Configura una plantilla obligatoria de PR (<code class="rounded bg-slate-900 px-1.5 py-0.5 text-emerald-300">.github/pull_request_template.md</code>)
              con contexto, alcance y cómo probar, y define <code class="rounded bg-slate-900 px-1.5 py-0.5 text-emerald-300">CODEOWNERS</code> para asignar revisores automáticamente según la ruta.
            </p>
          </div>
        </article>

        <!-- Error 4 -->
        <article data-category="cicd" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 04 · PIPELINES & ENTORNOS
            </span>
            <span class="font-mono text-xs text-slate-400">Seguridad</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Filtrar credenciales, API keys o tokens en código o logs del pipeline
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Un secreto subido a Git queda expuesto en el historial incluso si luego se borra en un commit posterior.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Activa <em>Secret scanning</em> y <em>Push protection</em> en GitHub, guarda credenciales en GitHub Secrets o un gestor externo (como Vault/Cloud KMS) y enmascara variables sensibles en los workflows.
            </p>
          </div>
        </article>

        <!-- Error 5 -->
        <article data-category="cicd" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 05 · PIPELINES & ENTORNOS
            </span>
            <span class="font-mono text-xs text-slate-400">Pipelines lentos/frágiles</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Pipelines que tardan 30+ minutos o fallan aleatoriamente ("flaky tests")
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Cuando el pipeline es lento o poco fiable, los desarrolladores ignoran los fallos o piden saltarse validaciones.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Usa caché de dependencias, paraleliza jobs independientes, ejecuta primero verificaciones rápidas en PR y aísla o corrige pruebas dependientes de red o tiempos fijos.
            </p>
          </div>
        </article>

        <!-- Error 6 -->
        <article data-category="cicd" class="error-card rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="rounded bg-rose-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-rose-300">
              ERROR 06 · PIPELINES & ENTORNOS
            </span>
            <span class="font-mono text-xs text-slate-400">Recompilar por entorno</span>
          </div>
          <h3 class="mt-3 text-lg font-bold text-white">
            Recompilar o reconstruir artefactos distintos para dev, staging y producción
          </h3>
          <p class="mt-2 text-sm text-slate-300">
            Lo que pasó pruebas en un entorno puede comportarse distinto en otro si el binario o imagen no es idéntico.
          </p>
          <div class="mt-4 rounded-xl border border-emerald-500/25 bg-emerald-950/25 p-4">
            <p class="font-mono text-xs font-semibold uppercase tracking-wide text-emerald-400">
              Solución
            </p>
            <p class="mt-1 text-sm text-slate-200">
              Construye una sola vez un artefacto inmutable (etiquetado con el SHA del commit), publícalo en un registry y promueve ese mismo artefacto entre entornos inyectando configuración por entorno.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <footer class="border-t border-slate-800 py-8 text-center text-xs text-slate-400">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
      Guía práctica de CI/CD y flujos colaborativos en GitHub — HTML + Tailwind CSS.
    </div>
  </footer>

  <script>
    // 1. Pestañas interactivas del flujo colaborativo
    const flowSteps = [
      {
        badge: 'PASO 01 · AISLAMIENTO DE CAMBIOS',
        title: 'Creación de rama corta vinculada a ticket/tarea',
        desc: 'Nadie commitea directo en la rama principal. Cada tarea parte de la rama base actualizada y sigue una convención clara (por ejemplo feat/HU-1042-validar-iban o fix/INC-889-timeout-auth) para rastrear el origen de cada cambio.',
        code: `git checkout main\ngit pull origin main\ngit checkout -b feat/HU-1042-validar-iban`
      },
      {
        badge: 'PASO 02 · VALIDACIÓN AUTOMÁTICA EN PR',
        title: 'Apertura de Pull Request y ejecución de checks de CI',
        desc: 'Al abrir el PR se ejecutan automáticamente compilación, pruebas unitarias, análisis estático (lint/calidad) y escaneo de seguridad. Las reglas de protección de rama bloquean el merge si algún check obligatorio falla.',
        code: `git add .\ngit commit -m "feat(iban): valida formato y digito control"\ngit push -u origin feat/HU-1042-validar-iban`
      },
      {
        badge: 'PASO 03 · GOBERNANZA Y REVISIÓN',
        title: 'Code Review por pares y aprobaciones vía CODEOWNERS',
        desc: 'Se revisan lógica de negocio, casos límite, pruebas y rendimiento. Con CODEOWNERS, módulos críticos (seguridad, infraestructura, pagos) exigen aprobación de los responsables del área.',
        code: `# Ejemplo de .github/CODEOWNERS\n/src/security/   @equipo-seguridad\n/infra/          @equipo-plataforma\n*                @tech-leads-squad`
      },
      {
        badge: 'PASO 04 · INTEGRACIÓN Y DESPLIEGUE',
        title: 'Merge controlado, generación de artefacto y promoción por entornos',
        desc: 'Tras aprobarse los checks y revisiones, el cambio se integra en la rama principal, se genera un artefacto versionado y el pipeline de CD lo despliega progresivamente (desarrollo/QA -> staging -> producción) con controles de aprobación.',
        code: `# Etiquetado de release y trazabilidad\ngit tag -a v1.14.0 -m "Release v1.14.0"\ngit push origin v1.14.0`
      }
    ];

    const tabs = document.querySelectorAll('.flow-tab');
    const flowBadge = document.getElementById('flow-badge');
    const flowTitle = document.getElementById('flow-title');
    const flowDesc = document.getElementById('flow-desc');
    const flowCode = document.getElementById('flow-code');

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const idx = Number(tab.dataset.tab);
        const step = flowSteps[idx];

        tabs.forEach((t) => {
          t.className = 'flow-tab rounded-lg border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 transition cursor-pointer';
        });
        tab.className = 'flow-tab rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition cursor-pointer';

        flowBadge.textContent = step.badge;
        flowTitle.textContent = step.title;
        flowDesc.textContent = step.desc;
        flowCode.innerHTML = `<code>${step.code}</code>`;
      });
    });

    // 2. Filtro de errores
    const filterBtns = document.querySelectorAll('.filter-btn');
    const errorCards = document.querySelectorAll('.error-card');

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;

        filterBtns.forEach((b) => {
          b.className = 'filter-btn rounded-lg border border-slate-800 bg-slate-900 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-800 cursor-pointer';
        });
        btn.className = 'filter-btn rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer';

        errorCards.forEach((card) => {
          const match = filter === 'all' || card.dataset.category === filter;
          card.classList.toggle('hidden', !match);
        });
      });
    });

    // 3. Simulador interactivo de pipeline
    const btnSim = document.getElementById('btn-simulador');
    const statusEl = document.getElementById('pipeline-status');
    const stages = document.querySelectorAll('.stage-card');
    let running = false;

    const stageMessages = [
      'Build OK (18s)',
      '142 tests OK',
      '0 críticos',
      'Desplegado en STG'
    ];

    btnSim.addEventListener('click', () => {
      if (running) return;
      running = true;
      btnSim.disabled = true;
      btnSim.classList.add('opacity-60');
      statusEl.textContent = 'Ejecutando...';
      statusEl.className = 'rounded-full bg-amber-500/20 px-2.5 py-0.5 font-mono text-xs text-amber-300';

      stages.forEach((s) => {
        s.className = 'stage-card rounded-lg border border-slate-800 bg-slate-950/80 p-3 transition';
        s.querySelector('.stage-msg').textContent = 'En espera';
        s.querySelector('.stage-msg').className = 'stage-msg mt-1 text-xs text-slate-400';
      });

      stages.forEach((stage, i) => {
        setTimeout(() => {
          stage.className = 'stage-card rounded-lg border border-amber-500/60 bg-amber-950/20 p-3 transition';
          stage.querySelector('.stage-msg').textContent = 'En progreso...';
          stage.querySelector('.stage-msg').className = 'stage-msg mt-1 text-xs text-amber-300';
        }, i * 650);

        setTimeout(() => {
          stage.className = 'stage-card rounded-lg border border-emerald-500/50 bg-emerald-950/20 p-3 transition';
          stage.querySelector('.stage-msg').textContent = stageMessages[i];
          stage.querySelector('.stage-msg').className = 'stage-msg mt-1 text-xs text-emerald-300';

          if (i === stages.length - 1) {
            statusEl.textContent = 'Éxito (todo en verde)';
            statusEl.className = 'rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-mono text-xs text-emerald-300';
            running = false;
            btnSim.disabled = false;
            btnSim.classList.remove('opacity-60');
          }
        }, i * 650 + 450);
      });
    });
  </script>
</body>
</html>