package com.compulsorycoach.ai.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.Check
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Divider
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.material3.TopAppBar
import androidx.compose.material3.TopAppBarDefaults
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateListOf
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.hilt.navigation.compose.hiltViewModel
import com.compulsorycoach.ai.data.models.DetectedError
import com.compulsorycoach.ai.data.models.ErrorSeverity
import com.compulsorycoach.ai.data.models.PracticeExercise
import com.compulsorycoach.ai.ui.theme.BackgroundCard
import com.compulsorycoach.ai.ui.theme.BackgroundCardLight
import com.compulsorycoach.ai.ui.theme.BackgroundDark
import com.compulsorycoach.ai.ui.theme.DividerColor
import com.compulsorycoach.ai.ui.theme.ErrorHigh
import com.compulsorycoach.ai.ui.theme.ErrorLow
import com.compulsorycoach.ai.ui.theme.ErrorMedium
import com.compulsorycoach.ai.ui.theme.NavyDeep
import com.compulsorycoach.ai.ui.theme.ScoreExcellent
import com.compulsorycoach.ai.ui.theme.TealAccent
import com.compulsorycoach.ai.ui.theme.TealLight
import com.compulsorycoach.ai.ui.theme.TextPrimary
import com.compulsorycoach.ai.ui.theme.TextSecondary
import com.compulsorycoach.ai.ui.viewmodels.ResultsViewModel

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun PracticeScreen(
    onBackClick: () -> Unit,
    viewModel: ResultsViewModel = hiltViewModel()
) {
    val result by viewModel.result.collectAsState()
    val completedExercises = remember { mutableStateListOf<String>() }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text(text = "Plan de Práctica", color = TextPrimary) },
                navigationIcon = {
                    IconButton(onClick = onBackClick) {
                        Icon(
                            Icons.AutoMirrored.Filled.ArrowBack,
                            contentDescription = "Atrás",
                            tint = TextPrimary
                        )
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(containerColor = NavyDeep)
            )
        },
        containerColor = BackgroundDark
    ) { padding ->
        val r = result
        if (r == null) {
            Box(
                modifier = Modifier.fillMaxSize().padding(padding),
                contentAlignment = Alignment.Center
            ) {
                CircularProgressIndicator(color = TealAccent)
            }
        } else {
            val errorsWithExercises = r.detectedErrors.filter { it.practiceExercises.isNotEmpty() }
            val allExercises = errorsWithExercises.flatMap { error ->
                error.practiceExercises.map { Pair(error, it) }
            }
            val done = completedExercises.size
            val total = allExercises.size

            LazyColumn(
                modifier = Modifier.fillMaxSize().padding(padding),
                contentPadding = PaddingValues(bottom = 32.dp)
            ) {
                item {
                    PracticeHeader(
                        elementName = r.elementId,
                        completed = done,
                        total = total
                    )
                }

                if (allExercises.isEmpty()) {
                    item {
                        Box(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(32.dp),
                            contentAlignment = Alignment.Center
                        ) {
                            Column(horizontalAlignment = Alignment.CenterHorizontally) {
                                Text(text = "🎉", style = MaterialTheme.typography.displayLarge)
                                Spacer(modifier = Modifier.height(12.dp))
                                Text(
                                    text = "¡Sin errores que practicar!",
                                    style = MaterialTheme.typography.titleMedium,
                                    color = ScoreExcellent,
                                    fontWeight = FontWeight.Bold,
                                    textAlign = TextAlign.Center
                                )
                                Text(
                                    text = "Tu ejecución fue excelente. Sigue practicando para mantener el nivel.",
                                    style = MaterialTheme.typography.bodyMedium,
                                    color = TextSecondary,
                                    textAlign = TextAlign.Center,
                                    modifier = Modifier.padding(top = 8.dp)
                                )
                            }
                        }
                    }
                } else {
                    items(errorsWithExercises) { error ->
                        ErrorPracticeSection(
                            error = error,
                            completedExercises = completedExercises,
                            onExerciseToggle = { key ->
                                if (completedExercises.contains(key)) {
                                    completedExercises.remove(key)
                                } else {
                                    completedExercises.add(key)
                                }
                            }
                        )
                    }
                }

                if (total > 0 && done == total) {
                    item {
                        Card(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(16.dp),
                            shape = RoundedCornerShape(14.dp),
                            colors = CardDefaults.cardColors(containerColor = ScoreExcellent.copy(alpha = 0.15f))
                        ) {
                            Column(
                                modifier = Modifier
                                    .fillMaxWidth()
                                    .padding(24.dp),
                                horizontalAlignment = Alignment.CenterHorizontally
                            ) {
                                Text(text = "🏅", style = MaterialTheme.typography.displayLarge)
                                Spacer(modifier = Modifier.height(8.dp))
                                Text(
                                    text = "¡Sesión Completada!",
                                    style = MaterialTheme.typography.titleLarge,
                                    color = ScoreExcellent,
                                    fontWeight = FontWeight.Bold
                                )
                                Text(
                                    text = "Completaste todos los ejercicios de práctica. ¡Excelente trabajo!",
                                    style = MaterialTheme.typography.bodyMedium,
                                    color = TextPrimary,
                                    textAlign = TextAlign.Center,
                                    modifier = Modifier.padding(top = 8.dp)
                                )
                            }
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun PracticeHeader(elementName: String, completed: Int, total: Int) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(16.dp),
        shape = RoundedCornerShape(16.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Column(modifier = Modifier.padding(20.dp)) {
            Text(
                text = "Plan de Corrección",
                style = MaterialTheme.typography.titleLarge,
                color = TextPrimary,
                fontWeight = FontWeight.Bold
            )
            Spacer(modifier = Modifier.height(4.dp))
            Text(
                text = "Ejercicios específicos para mejorar tu técnica",
                style = MaterialTheme.typography.bodyMedium,
                color = TextSecondary
            )

            if (total > 0) {
                Spacer(modifier = Modifier.height(16.dp))
                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Text(
                        text = "Progreso: $completed / $total",
                        style = MaterialTheme.typography.bodyMedium,
                        color = if (completed == total) ScoreExcellent else TealAccent,
                        fontWeight = FontWeight.Medium
                    )
                    Text(
                        text = "${if (total > 0) (completed * 100 / total) else 0}%",
                        style = MaterialTheme.typography.titleMedium,
                        color = TealAccent,
                        fontWeight = FontWeight.Bold
                    )
                }
            }
        }
    }
}

@Composable
private fun ErrorPracticeSection(
    error: DetectedError,
    completedExercises: List<String>,
    onExerciseToggle: (String) -> Unit
) {
    val (severityColor, severityLabel) = when (error.severity) {
        ErrorSeverity.HIGH -> Pair(ErrorHigh, "ALTO")
        ErrorSeverity.MEDIUM -> Pair(ErrorMedium, "MEDIO")
        ErrorSeverity.LOW -> Pair(ErrorLow, "BAJO")
    }

    Column(modifier = Modifier.padding(horizontal = 16.dp, vertical = 6.dp)) {
        Row(verticalAlignment = Alignment.CenterVertically) {
            Box(
                modifier = Modifier
                    .background(severityColor.copy(alpha = 0.15f), RoundedCornerShape(6.dp))
                    .padding(horizontal = 8.dp, vertical = 2.dp)
            ) {
                Text(
                    text = severityLabel,
                    style = MaterialTheme.typography.labelLarge,
                    color = severityColor,
                    fontWeight = FontWeight.Bold
                )
            }
            Spacer(modifier = Modifier.width(8.dp))
            Text(
                text = error.description,
                style = MaterialTheme.typography.bodyMedium,
                color = TextPrimary,
                fontWeight = FontWeight.Medium,
                modifier = Modifier.weight(1f)
            )
        }

        Spacer(modifier = Modifier.height(8.dp))

        error.practiceExercises.forEachIndexed { index, exercise ->
            val exerciseKey = "${error.description}_$index"
            val isCompleted = completedExercises.contains(exerciseKey)

            ExerciseCard(
                exercise = exercise,
                isCompleted = isCompleted,
                onToggle = { onExerciseToggle(exerciseKey) }
            )
        }

        Divider(color = DividerColor, modifier = Modifier.padding(top = 12.dp))
    }
}

@Composable
private fun ExerciseCard(
    exercise: PracticeExercise,
    isCompleted: Boolean,
    onToggle: () -> Unit
) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 4.dp),
        shape = RoundedCornerShape(12.dp),
        colors = CardDefaults.cardColors(
            containerColor = if (isCompleted) ScoreExcellent.copy(alpha = 0.1f) else BackgroundCardLight
        )
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.Top
            ) {
                Column(modifier = Modifier.weight(1f)) {
                    Text(
                        text = exercise.name,
                        style = MaterialTheme.typography.titleMedium,
                        color = if (isCompleted) ScoreExcellent else TealAccent,
                        fontWeight = FontWeight.SemiBold
                    )
                    Spacer(modifier = Modifier.height(4.dp))
                    Text(
                        text = exercise.description,
                        style = MaterialTheme.typography.bodyMedium,
                        color = if (isCompleted) TextSecondary else TextPrimary
                    )
                }
            }

            Spacer(modifier = Modifier.height(12.dp))

            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Row(
                    horizontalArrangement = Arrangement.spacedBy(12.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Column(horizontalAlignment = Alignment.CenterHorizontally) {
                        Text(
                            text = "${exercise.sets}",
                            style = MaterialTheme.typography.titleLarge,
                            color = TealAccent,
                            fontWeight = FontWeight.Bold
                        )
                        Text(
                            text = "series",
                            style = MaterialTheme.typography.bodySmall,
                            color = TextSecondary
                        )
                    }
                    Text(text = "×", color = TextSecondary, style = MaterialTheme.typography.titleMedium)
                    Column(horizontalAlignment = Alignment.CenterHorizontally) {
                        Text(
                            text = exercise.reps,
                            style = MaterialTheme.typography.titleLarge,
                            color = TealAccent,
                            fontWeight = FontWeight.Bold
                        )
                        Text(
                            text = "reps",
                            style = MaterialTheme.typography.bodySmall,
                            color = TextSecondary
                        )
                    }
                }

                Button(
                    onClick = onToggle,
                    shape = RoundedCornerShape(10.dp),
                    colors = ButtonDefaults.buttonColors(
                        containerColor = if (isCompleted) ScoreExcellent else TealAccent
                    ),
                    contentPadding = PaddingValues(horizontal = 16.dp, vertical = 8.dp)
                ) {
                    if (isCompleted) {
                        Icon(
                            Icons.Default.Check,
                            contentDescription = null,
                            tint = Color.White,
                            modifier = Modifier.size(16.dp)
                        )
                        Spacer(modifier = Modifier.width(4.dp))
                        Text(text = "Hecho", color = Color.White, fontWeight = FontWeight.Bold)
                    } else {
                        Text(text = "Marcar", color = Color.Black, fontWeight = FontWeight.Bold)
                    }
                }
            }

            if (exercise.targetCorrection.isNotBlank()) {
                Spacer(modifier = Modifier.height(8.dp))
                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .background(TealAccent.copy(alpha = 0.07f), RoundedCornerShape(6.dp))
                        .padding(8.dp)
                ) {
                    Text(text = "🎯 ", style = MaterialTheme.typography.bodySmall)
                    Text(
                        text = exercise.targetCorrection,
                        style = MaterialTheme.typography.bodySmall,
                        color = TealLight
                    )
                }
            }
        }
    }
}
