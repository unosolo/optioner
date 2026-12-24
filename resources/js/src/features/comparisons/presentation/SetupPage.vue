<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useComparison } from '@/features/comparisons'

const router = useRouter()
const comparison = useComparison()

const manualName = ref('')
const manualSpecs = ref('')

function addManual(): void {
  const added = comparison.addManualOption(
    manualName.value,
    manualSpecs.value,
  )

  if (added) {
    manualName.value = ''
    manualSpecs.value = ''
  }
}

async function submit(): Promise<void> {
  const succeeded = await comparison.compare()

  if (succeeded) {
    await router.push({
      name: 'comparison.results',
    })
  }
}
</script>

<template>
  <section class="max-w-3xl">
    <h1 class="text-3xl font-bold">
      Set up your comparison
    </h1>

    <p class="mt-2 text-slate-600">
      Selected:
      {{
        comparison.options.value
          .map((option) => option.name)
          .join(', ')
      }}
    </p>

    <div class="mt-6">
      <label
        for="need"
        class="mb-1 block font-medium"
      >
        What do you need?
      </label>

      <textarea
        id="need"
        :value="comparison.need.value"
        maxlength="500"
        placeholder="Which is best for travel and programming under $1,500?"
        class="min-h-32 w-full rounded-lg border border-slate-300 p-3"
        @input="
          comparison.setNeed(
            ($event.target as HTMLTextAreaElement).value
          )
        "
      />
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 ring-1 ring-slate-200">
      <h2 class="text-lg font-semibold">
        Add a manual option
      </h2>

      <input
        v-model="manualName"
        placeholder="Option name"
        class="mt-4 w-full rounded-lg border border-slate-300 px-3 py-2"
      >

      <input
        v-model="manualSpecs"
        placeholder='Specs JSON, e.g. {"ram":"16 GB"}'
        class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2"
      >

      <button
        type="button"
        class="mt-3 rounded-lg bg-slate-800 px-4 py-2 text-white"
        @click="addManual"
      >
        Add option
      </button>
    </div>

    <p
      v-if="comparison.error.value"
      class="mt-4 rounded-lg bg-red-50 p-3 text-red-700"
    >
      {{ comparison.error.value }}
    </p>

    <div class="mt-6 flex justify-between">
      <button
        type="button"
        class="rounded-lg border border-slate-300 px-4 py-2"
        @click="
          router.push({
            name: 'comparison.catalog',
          })
        "
      >
        Back
      </button>

      <button
        type="button"
        :disabled="
          !comparison.canCompare ||
          comparison.loading.value
        "
        class="rounded-lg bg-blue-600 px-5 py-2 text-white disabled:opacity-50"
        @click="submit"
      >
        {{ comparison.loading.value ? 'Comparing…' : 'Compare' }}
      </button>
    </div>
  </section>
</template>
