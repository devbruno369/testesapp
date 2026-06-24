package com.compulsorycoach.ai.ui.screens

import androidx.compose.animation.core.FastOutSlowInEasing
import androidx.compose.animation.core.animateFloatAsState
import androidx.compose.animation.core.tween
import androidx.compose.foundation.Canvas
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
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.FitnessCenter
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
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.geometry.Offset
import androidx.compose.ui.geometry.Size
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.StrokeCap
import androidx.compose.ui.graphics.drawscope.Stroke
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import com.compulsorycoach.ai.data.models.AnalysisResult
import com.compulsorycoach.ai.data.models.DetectedError
import com.compulsorycoach.ai.data.models.ErrorSeverity
import com.compulsorycoach.ai.ui.theme.BackgroundCard
import com.compulsorycoach.ai.ui.theme.BackgroundCardLight
import com.compulsorycoach.ai.ui.theme.BackgroundDark
import com.compulsorycoach.ai.ui.theme.DividerColor
import com.compulsorycoach.ai.ui.theme.ErrorHigh
import com.compulsorycoach.ai.ui.theme.ErrorLow
import com.compulsorycoach.ai.ui.theme.ErrorMedium
import com.compulsorycoach.ai.ui.theme.NavyDeep
import com.compulsorycoach.ai.ui.theme.ScoreDeveloping
import com.compulsorycoach.ai.ui.theme.ScoreExcellent
import com.compulsorycoach.ai.ui.theme.ScoreGood
import com.compulsorycoach.ai.ui.theme.ScoreAcceptable
import com.compulsorycoach.ai.ui.theme.ScoreLow
import com.compulsorycoach.ai.ui.theme.TealAccent
import com.compulsorycoach.ai.ui.theme.TealLight
import com.compulsorycoach.ai.ui.theme.TextPrimary
import com.compulsorycoach.ai.ui.theme.TextSecondary
import com.compulsorycoach.ai.ui.viewmodels.ResultsViewModel

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun ResultsScreen(
    onPracticeClick: (Long) -> Unit,
    onBackClick: () -> Unit,
    viewModel: ResultsViewModel = hiltViewModel()
) {
    val result by viewModel.result.collectAsState()

    val evaluationId = viewModel.evaluationId

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text(text = "Resultados del Análisis", color = TextPrimary) },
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
            ResultsContent(
                result = r,
                evaluationId = evaluationId,
                onPracticeClick = onPracticeClick,
                modifier = Modifier.padding(padding)
            )
        }
    }
}

@Composable
private fun ResultsContent(
    result: AnalysisResult,
    evaluationId: Long,
    onPracticeClick: (Long) -> Unit,
    modifier: Modifier = Modifier
) {
    val scoreColor = scoreColor(result.estimatedScore)
    val totalPotentialGain = result.detectedErrors.sumOf { it.potentialScoreGain.toDouble() }.toFloat()

    LazyColumn(
        modifier = modifier.fillMaxSize(),
        contentPadding = PaddingValues(bottom = 32.dp)
    ) {
        item { ScoreHeader(score = result.estimatedScore, scoreColor = scoreColor) }

        item {
            Card(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(horizontal = 16.dp, vertical = 8.dp),
                shape = RoundedCornerShape(14.dp),
                colors = CardDefaults.cardColors(containerColor = BackgroundCard)
            ) {
                Column(modifier = Modifier.padding(16.dp)) {
                    Text(
                        text = "Resumen",
                        style = MaterialTheme.typography.titleMedium,
                        color = TealLight,
                        fontWeight = FontWeight.SemiBold
                    )
                    Spacer(modifier = Modifier.height(8.dp))
                    Text(
                        text = result.summary,
                        style = MaterialTheme.typography.bodyMedium,
                        color = TextPrimary
                    )
                    if (totalPotentialGain > 0f) {
                        Spacer(modifier = Modifier.height(12.dp))
                        Row(
                            modifier = Modifier
                                .fillMaxWidth()
                                .background(TealAccent.copy(alpha = 0.1f), RoundedCornerShape(8.dp))
                                .padding(12.dp),
                            verticalAlignment = Alignment.CenterVertically
                        ) {
                            Text(text = "📈 ", style = MaterialTheme.typography.bodyLarge)
                            Text(
                                text = "Corrigiendo estos errores podrías ganar hasta +${String.format("%.1f", totalPotentialGain)} puntos",
                                style = MaterialTheme.typography.bodyMedium,
                                color = TealAccent,
                                fontWeight = FontWeight.Medium
                            )
                        }
                    }
                }
            }
        }

        if (result.detectedErrors.isNotEmpty()) {
            item {
                Spacer(modifier = Modifier.height(8.dp))
                Text(
                    text = "Errores Detectados (${result.detectedErrors.size})",
                    style = MaterialTheme.typography.titleLarge,
                    color = TextPrimary,
                    fontWeight = FontWeight.SemiBold,
                    modifier = Modifier.padding(horizontal = 16.dp, vertical = 4.dp)
                )
            }
            items(result.detectedErrors.sortedByDescending { it.severity.ordinal * -1 }) { error ->
                DetectedErrorCard(error = error)
            }
        } else {
            item {
                Card(
                    modifier = Modifier.fillMaxWidth().padding(16.dp),
                    colors = CardDefaults.cardColors(containerColor = BackgroundCard),
                    shape = RoundedCornerShape(14.dp)
                ) {
                    Column(
                        modifier = Modifier.padding(24.dp).fillMaxWidth(),
                        horizontalAlignment = Alignment.CenterHorizontally
                    ) {
                        Text(text = "🏆", style = MaterialTheme.typography.displayLarge)
                        Spacer(modifier = Modifier.height(8.dp))
                        Text(
                            text = "¡Excelente ejecución!",
                            style = MaterialTheme.typography.titleMedium,
                            color = ScoreExcellent,
                            fontWeight = FontWeight.Bold
                        )
                        Text(
                            text = "No se detectaron errores significativos",
                            style = MaterialTheme.typography.bodyMedium,
                            color = TextSecondary
                        )
                    }
                }
            }
        }

        if (result.detectedErrors.isNotEmpty()) {
            item {
                Spacer(modifier = Modifier.height(16.dp))
                Button(
                    onClick = { onPracticeClick(evaluationId) },
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(horizontal = 16.dp)
                        .height(56.dp),
                    shape = RoundedCornerShape(14.dp),
                    colors = ButtonDefaults.buttonColors(containerColor = TealAccent)
                ) {
                    Icon(
                        Icons.Default.FitnessCenter,
                        contentDescription = null,
                        tint = Color.Black,
                        modifier = Modifier.size(22.dp)
                    )
                    Spacer(modifier = Modifier.width(8.dp))
                    Text(
                        text = "Ver Ejercicios de Práctica",
                        color = Color.Black,
                        fontWeight = FontWeight.Bold,
                        style = MaterialTheme.typography.titleMedium
                    )
                }
            }
        }
    }
}

@Composable
private fun ScoreHeader(score: Float, scoreColor: Color) {
    var animationTriggered by remember { mutableStateOf(false) }

    LaunchedEffect(score) { animationTriggered = true }

    val animatedProgress by animateFloatAsState(
        targetValue = if (animationTriggered) score / 10f else 0f,
        animationSpec = tween(durationMillis = 1500, easing = FastOutSlowInEasing),
        label = "scoreAnim"
    )

    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(16.dp),
        shape = RoundedCornerShape(20.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Column(
            modifier = Modifier
                .fillMaxWidth()
                .padding(24.dp),
            horizontalAlignment = Alignment.CenterHorizontally
        ) {
            Text(
                text = "Puntuación Estimada",
                style = MaterialTheme.typography.titleMedium,
                color = TextSecondary
            )
            Spacer(modifier = Modifier.height(20.dp))

            Box(contentAlignment = Alignment.Center) {
                Canvas(modifier = Modifier.size(160.dp)) {
                    val stroke = 14.dp.toPx()
                    val inset = stroke / 2f
                    drawArc(
                        color = Color.White.copy(alpha = 0.07f),
                        startAngle = -90f,
                        sweepAngle = 360f,
                        useCenter = false,
                        topLeft = Offset(inset, inset),
                        size = Size(size.width - stroke, size.height - stroke),
                        style = Stroke(width = stroke, cap = StrokeCap.Round)
                    )
                    drawArc(
                        color = scoreColor,
                        startAngle = -90f,
                        sweepAngle = 360f * animatedProgress,
                        useCenter = false,
                        topLeft = Offset(inset, inset),
                        size = Size(size.width - stroke, size.height - stroke),
                        style = Stroke(width = stroke, cap = StrokeCap.Round)
                    )
                }
                Column(horizontalAlignment = Alignment.CenterHorizontally) {
                    Text(
                        text = String.format("%.1f", score),
                        fontSize = 42.sp,
                        fontWeight = FontWeight.Bold,
                        color = scoreColor
                    )
                    Text(
                        text = "/ 10",
                        style = MaterialTheme.typography.bodyMedium,
                        color = TextSecondary
                    )
                }
            }

            Spacer(modifier = Modifier.height(16.dp))
            Text(
                text = scoreLabel(score),
                style = MaterialTheme.typography.titleMedium,
                color = scoreColor,
                fontWeight = FontWeight.SemiBold
            )
        }
    }
}

@Composable
private fun DetectedErrorCard(error: DetectedError) {
    val (severityColor, severityLabel) = when (error.severity) {
        ErrorSeverity.HIGH -> Pair(ErrorHigh, "ALTO")
        ErrorSeverity.MEDIUM -> Pair(ErrorMedium, "MEDIO")
        ErrorSeverity.LOW -> Pair(ErrorLow, "BAJO")
    }

    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 16.dp, vertical = 5.dp),
        shape = RoundedCornerShape(14.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween,
                verticalAlignment = Alignment.CenterVertically
            ) {
                Box(
                    modifier = Modifier
                        .background(severityColor.copy(alpha = 0.15f), RoundedCornerShape(6.dp))
                        .padding(horizontal = 10.dp, vertical = 3.dp)
                ) {
                    Text(
                        text = severityLabel,
                        style = MaterialTheme.typography.labelLarge,
                        color = severityColor,
                        fontWeight = FontWeight.Bold
                    )
                }
                Text(
                    text = "−${String.format("%.1f", error.potentialScoreGain)} pts posibles",
                    style = MaterialTheme.typography.bodySmall,
                    color = TealAccent,
                    fontWeight = FontWeight.Medium
                )
            }

            Spacer(modifier = Modifier.height(10.dp))

            Text(
                text = error.description,
                style = MaterialTheme.typography.bodyLarge,
                color = TextPrimary,
                fontWeight = FontWeight.Medium
            )

            Spacer(modifier = Modifier.height(8.dp))
            Divider(color = DividerColor)
            Spacer(modifier = Modifier.height(8.dp))

            Row {
                Text(text = "💡 ", style = MaterialTheme.typography.bodySmall)
                Column {
                    Text(
                        text = "Corrección:",
                        style = MaterialTheme.typography.labelLarge,
                        color = TealLight,
                        fontWeight = FontWeight.SemiBold
                    )
                    Text(
                        text = error.correction,
                        style = MaterialTheme.typography.bodyMedium,
                        color = TextSecondary
                    )
                }
            }

            if (error.potentialScoreGain > 0f) {
                Spacer(modifier = Modifier.height(8.dp))
                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .background(TealAccent.copy(alpha = 0.08f), RoundedCornerShape(8.dp))
                        .padding(10.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Text(text = "📈 ", style = MaterialTheme.typography.bodySmall)
                    Text(
                        text = "Corregir esto mejoraría tu nota en +${String.format("%.1f", error.potentialScoreGain)} puntos",
                        style = MaterialTheme.typography.bodySmall,
                        color = TealAccent
                    )
                }
            }
        }
    }
}

private fun scoreColor(score: Float): Color = when {
    score >= 9f -> ScoreExcellent
    score >= 8f -> ScoreGood
    score >= 7f -> ScoreAcceptable
    score >= 6f -> ScoreDeveloping
    else -> ScoreLow
}

private fun scoreLabel(score: Float): String = when {
    score >= 9f -> "Sobresaliente"
    score >= 8f -> "Bueno"
    score >= 7f -> "Aceptable"
    score >= 6f -> "En Desarrollo"
    score >= 5f -> "Básico"
    else -> "Inicial"
}

