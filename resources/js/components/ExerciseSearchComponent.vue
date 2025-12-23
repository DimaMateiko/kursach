<template>
    <div>
        <div class="flex justify-center">
            <label
                class="bg-slate-700 text-sm font-bold mb-2 rounded px-4 py-2 w-[33%] text-center"
                >Exercises</label
            >
        </div>
        <ul class="mb-6">
            <li
                v-if="selectedExercises.length === 0"
                class="bg-slate-700 p-2 rounded mb-1 text-white"
            >
                No exercises selected.
            </li>
            <li
                v-for="exercise in selectedExercises"
                :key="exercise.id"
                class="bg-rose-600 p-2 rounded mb-1 flex justify-between items-center text-black font-bold"
            >
                <div class="flex items-center space-x-2">
                    {{ exercise.name }}

                    <!-- Вес -->
                    <!-- Вес -->
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <!-- Вес -->
                        <input
                            type="number"
                            :name="'weights[' + exercise.id + ']'"
                            v-model.number="exercise.weight"
                            placeholder="Weight (kg)"
                            min="0"
                            class="rounded py-1 px-3 text-black w-32"
                        />

                        <!-- Подходы -->
                        <input
                            type="number"
                            :name="'sets[' + exercise.id + ']'"
                            v-model.number="exercise.sets"
                            placeholder="Sets"
                            min="1"
                            class="rounded py-1 px-3 text-black w-32"
                        />

                        <!-- Повторения -->
                        <input
                            type="number"
                            :name="'reps[' + exercise.id + ']'"
                            v-model.number="exercise.reps"
                            placeholder="Reps"
                            min="1"
                            class="rounded py-1 px-3 text-black w-32"
                        />
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <button
                        type="button"
                        @click="removeExercise(exercise)"
                        class="flex items-center justify-center w-8 h-8 bg-slate-900 text-rose-600 hover:bg-rose-600 hover:text-white rounded-full transition-colors duration-200"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            class="w-4 h-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 6l12 12M6 18L18 6"
                            />
                        </svg>
                    </button>

                    <input
                        type="hidden"
                        name="selectedExercises[]"
                        :value="exercise.id"
                    />
                </div>
            </li>
        </ul>

        <div class="mb-2 relative">
            <ul class="mb-6">
                <div v-if="exercises.length !== 0" class="flex justify-center">
                    <label
                        class="bg-slate-700 text-sm font-bold mb-2 rounded px-4 py-2 w-[33%] text-center"
                        >Results</label
                    >
                </div>
                <li
                    v-for="exercise in exercises"
                    :key="exercise.id"
                    class="bg-slate-700 p-2 rounded mb-1 flex justify-between items-center text-white"
                >
                    {{ exercise.name }}
                    <button
                        type="button"
                        @click="addExercise(exercise)"
                        class="text-rose-600 bg-slate-900 hover:bg-rose-600 hover:text-slate-900 font-bold p-1 rounded-lg"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-6 h-6"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                            />
                        </svg>
                    </button>
                </li>
            </ul>

            <div class="flex justify-center">
                <label
                    class="bg-slate-700 text-sm font-bold mb-2 rounded px-4 py-2 w-[33%] text-center"
                    >Search</label
                >
            </div>
            <input
                type="text"
                name="search"
                id="search"
                v-model="search"
                @input="searchExercises"
                @keydown.enter.prevent
                placeholder="Search Exercises"
                class="shadow appearance-none border rounded w-full py-2 px-3 pr-10 text-white bg-slate-700 leading-tight focus:outline-none focus:shadow-outline"
            />
        </div>

        <div v-if="error" class="mb-4 text-red-500">
            {{ error }}
        </div>
    </div>
</template>

<script>
import axios from "axios";
import _ from "lodash";

export default {
    props: ["initSelectedExercises"],
    data() {
        return {
            search: null,
            exercises: [],
            selectedExercises: this.initSelectedExercises || [],
            error: null,
        };
    },
    methods: {
        searchExercises: _.debounce(function () {
            if (this.search.length < 3) {
                this.exercises = [];
                return;
            }
            axios
                .post("/api/exercises", {
                    search: this.search,
                    exclude: this.selectedExercises.map((item) => item.id),
                })
                .then((response) => {
                    this.exercises = response.data;
                })
                .catch(() => {
                    this.error = "Error occurred while searching.";
                });
        }, 500),
        addExercise(exercise) {
            this.selectedExercises.push(exercise);
            this.exercises = this.exercises.filter(
                (item) => item.id !== exercise.id
            );
        },
        removeExercise(exercise) {
            this.selectedExercises = this.selectedExercises.filter(
                (item) => item.id !== exercise.id
            );
            this.exercises = this.exercises
                ? this.exercises.concat(exercise)
                : [exercise];
        },
    },
};
</script>
