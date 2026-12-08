<script setup>
import {ref, useId} from "vue";

defineProps({
  input: { type: Object, required: true },
});

const id = useId();
const inputId = `ingredient-input-${id}`;
const listId = `ingredient-list-${id}`;
const ingredients = ref([]);

async function searchIngredients(term) {
  if (!term) {
    ingredients.value = [];
    return;
  }
  try {
    const response = await fetch(route("ingredients.searchByTerm", term));
    if (response.ok) {
      ingredients.value = await response.json();
    }
  } catch (error) {
    console.log("Error searching: ", error);
  }
}
</script>

<template>
  <div class="flex flex-col w-full gap-1">
    <label :for="inputId">Ingredient</label>
    <input
        v-model="input.name"
        :id="inputId"
        :list="listId"
        @input="searchIngredients($event.target.value)"
        class="bg-gray-200 dark:bg-gray-800 p-2 w-full invalid:border-1 invalid:border-red-500"
        maxlength="64"
        minlength="1"
        required />
    <datalist :id="listId">
      <option
          v-for="ingredient in ingredients"
          :key="ingredient.id"
          :value="ingredient.name">
        {{ ingredient.name }}
      </option>
    </datalist>
  </div>
</template>