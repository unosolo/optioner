<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useComparison } from '@/features/comparisons'

const router = useRouter()
const comparison = useComparison()

function startOver(): void {
  comparison.reset()
  router.push({ name: 'comparison.catalog' })
}
</script>

<template>
  <section v-if="comparison.result.value">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold">Recommendation</h1>

      <span
        class="rounded-full bg-amber-100 px-3 py-1 text-sm text-amber-800"
      >
        {{
          comparison.result.value.source === 'sample'
            ? 'Sample response'
            : 'AI-generated'
        }}
      </span>
    </div>

    <div class="mt-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
      <h2 class="text-xl font-semibold">
        {{ comparison.result.value.recommendation }}
      </h2>

      <p class="mt-3 text-slate-700">
        {{ comparison.result.value.reasoning }}
      </p>
    </div>

    <h2 class="mt-8 text-xl font-semibold">Relevant specs</h2>

    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <article
        v-for="option in comparison.result.value.options"
        :key="option.name"
        class="rounded-xl bg-white p-4 ring-1 ring-slate-200"
      >
        <h3 class="font-semibold">{{ option.name }}</h3>

        <div
          v-for="(value, key) in option.specs"
          :key="key"
          class="mt-2 text-sm text-slate-600"
        >
          {{ key }}: {{ value }}
        </div>
      </article>
    </div>

    <h2 class="mt-8 text-xl font-semibold">Trade-offs</h2>

    <ul class="mt-3 list-disc space-y-2 pl-5 text-slate-700">
      <li
        v-for="tradeoff in comparison.result.value.tradeoffs"
        :key="tradeoff"
      >
        {{ tradeoff }}
      </li>
    </ul>

    <div class="mt-8 flex gap-3">
      <button
        type="button"
        class="rounded-lg border border-slate-300 px-4 py-2"
        @click="router.push({ name: 'comparison.setup' })"
      >
        Edit comparison
      </button>

      <button
        type="button"
        class="rounded-lg bg-blue-600 px-4 py-2 text-white"
        @click="startOver"
      >
        Start over
      </button>
    </div>
  </section>

  <section v-else>
    <p>No comparison result is available.</p>

    <button
      type="button"
      class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-white"
      @click="router.push({ name: 'comparison.catalog' })"
    >
      Start comparison
    </button>
  </section>
</template>
