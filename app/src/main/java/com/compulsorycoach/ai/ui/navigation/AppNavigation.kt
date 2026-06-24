package com.compulsorycoach.ai.ui.navigation

import androidx.compose.runtime.Composable
import androidx.navigation.NavType
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.rememberNavController
import androidx.navigation.navArgument
import com.compulsorycoach.ai.ui.screens.AnalysisScreen
import com.compulsorycoach.ai.ui.screens.ElementDetailScreen
import com.compulsorycoach.ai.ui.screens.HomeScreen
import com.compulsorycoach.ai.ui.screens.LibraryScreen
import com.compulsorycoach.ai.ui.screens.PracticeScreen
import com.compulsorycoach.ai.ui.screens.ResultsScreen

@Composable
fun AppNavigation() {
    val navController = rememberNavController()

    NavHost(navController = navController, startDestination = "home") {

        composable("home") {
            HomeScreen(
                onLevelSelected = { levelId -> navController.navigate("library/$levelId") },
                onHistoryItemClick = { evalId -> navController.navigate("results/$evalId") }
            )
        }

        composable(
            route = "library/{levelId}",
            arguments = listOf(navArgument("levelId") { type = NavType.IntType })
        ) {
            LibraryScreen(
                onElementClick = { elementId -> navController.navigate("element/$elementId") },
                onBackClick = { navController.popBackStack() }
            )
        }

        composable(route = "element/{elementId}") {
            ElementDetailScreen(
                onAnalyzeClick = { elementId -> navController.navigate("analysis/$elementId") },
                onBackClick = { navController.popBackStack() }
            )
        }

        composable(route = "analysis/{elementId}") { backStackEntry ->
            val elementId = backStackEntry.arguments?.getString("elementId") ?: ""
            AnalysisScreen(
                elementId = elementId,
                onAnalysisComplete = { evalId ->
                    navController.navigate("results/$evalId") {
                        popUpTo("analysis/$elementId") { inclusive = true }
                    }
                },
                onBackClick = { navController.popBackStack() }
            )
        }

        composable(
            route = "results/{evaluationId}",
            arguments = listOf(navArgument("evaluationId") { type = NavType.LongType })
        ) {
            ResultsScreen(
                onPracticeClick = { evalId -> navController.navigate("practice/$evalId") },
                onBackClick = { navController.popBackStack() }
            )
        }

        composable(
            route = "practice/{evaluationId}",
            arguments = listOf(navArgument("evaluationId") { type = NavType.LongType })
        ) {
            PracticeScreen(
                onBackClick = { navController.popBackStack() }
            )
        }
    }
}
