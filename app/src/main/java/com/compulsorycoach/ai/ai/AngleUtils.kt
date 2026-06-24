package com.compulsorycoach.ai.ai

import com.compulsorycoach.ai.data.models.PoseLandmark
import kotlin.math.*

object AngleUtils {

    fun angleBetweenThreePoints(a: PoseLandmark, b: PoseLandmark, c: PoseLandmark): Float {
        val abX = a.x - b.x
        val abY = a.y - b.y
        val cbX = c.x - b.x
        val cbY = c.y - b.y

        val dot = abX * cbX + abY * cbY
        val magAB = sqrt(abX * abX + abY * abY)
        val magCB = sqrt(cbX * cbX + cbY * cbY)

        if (magAB == 0f || magCB == 0f) return 0f
        val cosAngle = (dot / (magAB * magCB)).coerceIn(-1f, 1f)
        return Math.toDegrees(acos(cosAngle).toDouble()).toFloat()
    }

    fun verticalDeviation(top: PoseLandmark, bottom: PoseLandmark): Float {
        val dx = top.x - bottom.x
        val dy = top.y - bottom.y
        if (dy == 0f) return 90f
        return Math.toDegrees(atan2(abs(dx), abs(dy)).toDouble()).toFloat()
    }

    fun horizontalSeparation(left: PoseLandmark, right: PoseLandmark): Float {
        val dx = abs(left.x - right.x)
        val dy = abs(left.y - right.y)
        return Math.toDegrees(atan2(dx, dy).toDouble()).toFloat()
    }

    fun distanceNormalized(a: PoseLandmark, b: PoseLandmark): Float {
        val dx = a.x - b.x
        val dy = a.y - b.y
        return sqrt(dx * dx + dy * dy)
    }

    // Body height (nose to ankle mid) for normalization
    fun bodyHeight(landmarks: List<PoseLandmark>): Float {
        val nose = landmarks.getOrNull(0) ?: return 1f
        val leftAnkle = landmarks.getOrNull(27) ?: return 1f
        val rightAnkle = landmarks.getOrNull(28) ?: return 1f
        val ankleY = (leftAnkle.y + rightAnkle.y) / 2f
        return abs(ankleY - nose.y).coerceAtLeast(0.01f)
    }
}
